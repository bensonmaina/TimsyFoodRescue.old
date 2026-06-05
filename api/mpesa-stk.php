<?php
/**
 * M-Pesa STK Push (Lipa na M-Pesa Online) via Safaricom Daraja.
 * Records a pending cash donation, then initiates the STK push.
 */
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$phone  = normalize_phone_ke(trim($input['phone'] ?? ''));
$amount = (int) round((float)($input['amount'] ?? 0));

if (!preg_match('/^2547\d{8}$/', $phone) || $amount < 1) {
    echo json_encode(['success' => false, 'message' => 'Please provide a valid Safaricom number and amount.']);
    exit;
}

// Try to find donor name from previous donations with this phone number
$pdo = db();
$name = '';
$prev = $pdo->prepare("SELECT donor_name FROM cash_donations WHERE phone = ? AND donor_name != '' AND donor_name != 'M-Pesa Donor' ORDER BY id DESC LIMIT 1");
$prev->execute([$phone]);
$row = $prev->fetch(PDO::FETCH_ASSOC);
if ($row && !empty($row['donor_name'])) {
    $name = $row['donor_name'];
}
if ($name === '') {
    // Also check food_donations table for the same phone
    $prev2 = $pdo->prepare("SELECT donor_name FROM food_donations WHERE phone = ? AND donor_name != '' ORDER BY id DESC LIMIT 1");
    $prev2->execute([$phone]);
    $row2 = $prev2->fetch(PDO::FETCH_ASSOC);
    if ($row2 && !empty($row2['donor_name'])) {
        $name = $row2['donor_name'];
    }
}
if ($name === '') {
    $name = 'M-Pesa Donor';
}

// Record pending donation
$pdo->prepare("INSERT INTO cash_donations (donor_name, phone, amount, method, status) VALUES (?,?,?,?,'pending')")
    ->execute([$name, $phone, $amount, 'mpesa']);
$donationId = $pdo->lastInsertId();

// If credentials are not configured, return graceful fallback
if (MPESA_CONSUMER_KEY === 'YOUR_CONSUMER_KEY' || MPESA_PASSKEY === 'YOUR_LIPA_NA_MPESA_PASSKEY') {
    echo json_encode([
        'success' => false,
        'message' => 'M-Pesa is not yet configured. Please use the Paybill tab: Paybill ' . MPESA_PAYBILL . ', Account ' . MPESA_ACCOUNT . '.'
    ]);
    exit;
}

$base = MPESA_ENV === 'production' ? 'https://api.safaricom.co.ke' : 'https://sandbox.safaricom.co.ke';

function mpesa_curl(string $url, array $headers, ?string $body = null) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    if ($body !== null) { curl_setopt($ch, CURLOPT_POST, true); curl_setopt($ch, CURLOPT_POSTFIELDS, $body); }
    $res = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    return [$res, $err];
}

// 1. OAuth token
[$tokenRes, $err] = mpesa_curl(
    $base . '/oauth/v1/generate?grant_type=client_credentials',
    ['Authorization: Basic ' . base64_encode(MPESA_CONSUMER_KEY . ':' . MPESA_CONSUMER_SECRET)]
);
$token = json_decode($tokenRes, true)['access_token'] ?? null;
if (!$token) {
    echo json_encode(['success' => false, 'message' => 'Could not authenticate with M-Pesa. Try the Paybill option.']);
    exit;
}

// 2. STK push
$timestamp = date('YmdHis');
$password  = base64_encode(MPESA_SHORTCODE . MPESA_PASSKEY . $timestamp);
$payload = json_encode([
    'BusinessShortCode' => MPESA_SHORTCODE,
    'Password'          => $password,
    'Timestamp'         => $timestamp,
    'TransactionType'   => 'CustomerPayBillOnline',
    'Amount'            => $amount,
    'PartyA'            => $phone,
    'PartyB'            => MPESA_SHORTCODE,
    'PhoneNumber'       => $phone,
    'CallBackURL'       => MPESA_CALLBACK_URL,
    'AccountReference'  => MPESA_ACCOUNT,
    'TransactionDesc'   => 'Donation #' . $donationId,
]);
[$stkRes, $err] = mpesa_curl(
    $base . '/mpesa/stkpush/v1/processrequest',
    ['Authorization: Bearer ' . $token, 'Content-Type: application/json'],
    $payload
);
$stk = json_decode($stkRes, true);

if (isset($stk['ResponseCode']) && $stk['ResponseCode'] === '0') {
    // Save CheckoutRequestID as reference
    $pdo->prepare("UPDATE cash_donations SET reference = ? WHERE id = ?")
        ->execute([$stk['CheckoutRequestID'] ?? null, $donationId]);
    echo json_encode(['success' => true, 'message' => 'Check your phone and enter your M-Pesa PIN to complete the donation.']);
} else {
    // Mark donation as failed when STK push fails
    $pdo->prepare("UPDATE cash_donations SET status = 'failed' WHERE id = ?")
        ->execute([$donationId]);
    echo json_encode(['success' => false, 'message' => $stk['errorMessage'] ?? 'M-Pesa request failed. Please use the Paybill option.']);
}
