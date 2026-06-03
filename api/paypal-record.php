<?php
/**
 * Records a completed PayPal donation captured client-side.
 */
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$name      = trim($input['name'] ?? 'PayPal donor');
$email     = trim($input['email'] ?? '');
$amount    = (float)($input['amount'] ?? 0);
$reference = trim($input['reference'] ?? '');

if ($amount <= 0 || $reference === '') {
    echo json_encode(['success' => false, 'message' => 'Invalid donation data.']);
    exit;
}

if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $email = ''; }

db()->prepare("INSERT INTO cash_donations (donor_name, email, amount, method, reference, status) VALUES (?,?,?,?,?,'completed')")
    ->execute([$name, $email, $amount, 'paypal', $reference]);

echo json_encode(['success' => true, 'message' => 'Donation recorded. Thank you!']);
