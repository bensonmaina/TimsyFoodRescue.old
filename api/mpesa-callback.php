<?php
/**
 * M-Pesa STK callback endpoint. Safaricom posts the transaction result here.
 * Must be publicly reachable (set MPESA_CALLBACK_URL in config).
 */
require_once __DIR__ . '/../includes/functions.php';

$raw = file_get_contents('php://input');
@file_put_contents(__DIR__ . '/mpesa-callback.log', date('c') . ' ' . $raw . PHP_EOL, FILE_APPEND);

$data = json_decode($raw, true);
$cb = $data['Body']['stkCallback'] ?? null;

if ($cb) {
    $checkoutId = $cb['CheckoutRequestID'] ?? '';
    $resultCode = $cb['ResultCode'] ?? 1;
    $status = ((int)$resultCode === 0) ? 'completed' : 'failed';

    $mpesaReceipt = null;
    if ($status === 'completed' && !empty($cb['CallbackMetadata']['Item'])) {
        foreach ($cb['CallbackMetadata']['Item'] as $item) {
            if (($item['Name'] ?? '') === 'MpesaReceiptNumber') { $mpesaReceipt = $item['Value']; }
        }
    }

    try {
        $stmt = db()->prepare("UPDATE cash_donations SET status = ?, reference = COALESCE(?, reference) WHERE reference = ?");
        $stmt->execute([$status, $mpesaReceipt, $checkoutId]);
    } catch (Throwable $e) {
        // logged above
    }
}

// Acknowledge to Safaricom
header('Content-Type: application/json');
echo json_encode(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
