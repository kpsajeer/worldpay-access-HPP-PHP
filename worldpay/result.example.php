<?php
// Example: worldpay/result.php
require_once __DIR__ . '/../lib/Worldpay.php';
use Potp\Worldpay\Client;

// Load config from a secure location
$config = [
    'username' => 'your_user',
    'password' => 'your_pass',
    'entity'   => 'your_entity',
    'sandbox'  => true,
];
$client = new Client($config);

// Get transaction/payment info from request/session
$transactionId = $_GET['transactionId'] ?? null;
$paymentUrl = $_GET['paymentUrl'] ?? null;
$status = $_GET['status'] ?? 'unknown';

// Validate payment if paymentUrl is provided
$paymentCompleted = false;
if ($paymentUrl) {
    $paymentCompleted = $client->validatePayment($paymentUrl);
}

// Show result to user
if ($status === 'success' && $paymentCompleted) {
    echo "Thank you. Your payment is successful. Your order has been received.";
} elseif ($status === 'success') {
    echo "Thank you. Your payment request has been received and is being processed by Worldpay.";
} else {
    echo "Unfortunately your payment has failed. Please try again or contact support.";
}
