<?php
/**
 * M-Pesa STK callback endpoint. Safaricom posts the transaction result here.
 * Must be publicly reachable (set MPESA_CALLBACK_URL in config).
 */
require_once __DIR__ . '/../includes/functions.php';

$raw = file_get_contents('php://input');
$logFile = __DIR__ . '/mpesa-callback.log';
$logEntry = date('c') . ' - CALLBACK RECEIVED' . PHP_EOL . $raw . PHP_EOL . str_repeat('-', 80) . PHP_EOL;
@file_put_contents($logFile, $logEntry, FILE_APPEND);

$data = json_decode($raw, true);
$cb = $data['Body']['stkCallback'] ?? null;

if ($cb) {
    $checkoutId = $cb['CheckoutRequestID'] ?? '';
    $resultCode = $cb['ResultCode'] ?? 1;
    $resultDesc = $cb['ResultDesc'] ?? 'Unknown error';
    $status = ((int)$resultCode === 0) ? 'completed' : 'failed';

    $mpesaReceipt = null;
    $amount = null;
    $phone = null;

    if ($status === 'completed' && !empty($cb['CallbackMetadata']['Item'])) {
        foreach ($cb['CallbackMetadata']['Item'] as $item) {
            $name = $item['Name'] ?? '';
            $value = $item['Value'] ?? null;
            if ($name === 'MpesaReceiptNumber') { $mpesaReceipt = $value; }
            if ($name === 'Amount') { $amount = $value; }
            if ($name === 'PhoneNumber') { $phone = $value; }
        }
    }

    $logDetails = date('c') . ' - CALLBACK PROCESSED' . PHP_EOL;
    $logDetails .= 'CheckoutRequestID: ' . $checkoutId . PHP_EOL;
    $logDetails .= 'ResultCode: ' . $resultCode . PHP_EOL;
    $logDetails .= 'ResultDesc: ' . $resultDesc . PHP_EOL;
    $logDetails .= 'Status: ' . $status . PHP_EOL;
    $logDetails .= 'MpesaReceiptNumber: ' . ($mpesaReceipt ?? 'N/A') . PHP_EOL;
    $logDetails .= 'Amount: ' . ($amount ?? 'N/A') . PHP_EOL;
    $logDetails .= 'PhoneNumber: ' . ($phone ?? 'N/A') . PHP_EOL;
    $logDetails .= str_repeat('-', 80) . PHP_EOL;
    @file_put_contents($logFile, $logDetails, FILE_APPEND);

    try {
        $pdo = db();
        // If we have a phone number, try to find a real donor name from previous donations
        if ($phone) {
            $prev = $pdo->prepare("SELECT donor_name FROM cash_donations WHERE phone = ? AND donor_name != '' AND donor_name != 'M-Pesa Donor' ORDER BY id DESC LIMIT 1");
            $prev->execute([$phone]);
            $row = $prev->fetch(PDO::FETCH_ASSOC);
            if (!$row || empty($row['donor_name'])) {
                $prev2 = $pdo->prepare("SELECT donor_name FROM food_donations WHERE phone = ? AND donor_name != '' ORDER BY id DESC LIMIT 1");
                $prev2->execute([$phone]);
                $row = $prev2->fetch(PDO::FETCH_ASSOC);
            }
            if ($row && !empty($row['donor_name'])) {
                $pdo->prepare("UPDATE cash_donations SET donor_name = ? WHERE reference = ? AND (donor_name = '' OR donor_name = 'M-Pesa Donor')")
                    ->execute([$row['donor_name'], $checkoutId]);
            }
        }
        $stmt = $pdo->prepare("UPDATE cash_donations SET status = ?, reference = COALESCE(?, reference) WHERE reference = ?");
        $result = $stmt->execute([$status, $mpesaReceipt, $checkoutId]);
        
        $dbLog = date('c') . ' - DATABASE UPDATE' . PHP_EOL;
        $dbLog .= 'CheckoutRequestID: ' . $checkoutId . PHP_EOL;
        $dbLog .= 'Status: ' . $status . PHP_EOL;
        $dbLog .= 'Reference: ' . ($mpesaReceipt ?? 'unchanged') . PHP_EOL;
        $dbLog .= 'Update Success: ' . ($result ? 'YES' : 'NO') . PHP_EOL;
        $dbLog .= 'Rows Affected: ' . $stmt->rowCount() . PHP_EOL;
        $dbLog .= str_repeat('-', 80) . PHP_EOL;
        @file_put_contents($logFile, $dbLog, FILE_APPEND);
    } catch (Throwable $e) {
        $errorLog = date('c') . ' - DATABASE ERROR' . PHP_EOL;
        $errorLog .= 'Error: ' . $e->getMessage() . PHP_EOL;
        $errorLog .= str_repeat('-', 80) . PHP_EOL;
        @file_put_contents($logFile, $errorLog, FILE_APPEND);
    }
} else {
    $errorLog = date('c') . ' - INVALID CALLBACK FORMAT' . PHP_EOL;
    $errorLog .= 'Raw data: ' . $raw . PHP_EOL;
    $errorLog .= str_repeat('-', 80) . PHP_EOL;
    @file_put_contents($logFile, $errorLog, FILE_APPEND);
}

// Acknowledge to Safaricom
header('Content-Type: application/json');
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
