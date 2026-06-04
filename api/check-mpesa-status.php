<?php
/**
 * Check M-Pesa payment status by CheckoutRequestID
 * Called by the frontend polling mechanism
 */
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$checkoutId = $_GET['checkoutId'] ?? '';

if (empty($checkoutId)) {
    echo json_encode(['status' => 'error', 'message' => 'Missing checkoutId']);
    exit;
}

try {
    $stmt = db()->prepare("SELECT status, reference FROM cash_donations WHERE reference = ? AND method = 'mpesa' LIMIT 1");
    $stmt->execute([$checkoutId]);
    $donation = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($donation) {
        echo json_encode(['status' => $donation['status'], 'reference' => $donation['reference']]);
    } else {
        echo json_encode(['status' => 'pending']);
    }
} catch (Throwable $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
