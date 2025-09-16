<?php
// Example: worldpay/webhook.php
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

// Get raw POST data
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if (!$data) {
    http_response_code(200);
    exit('Invalid JSON');
}

// Extract event details
$eventType = $data['eventDetails']['type'] ?? '';
$transactionId = $data['eventDetails']['transactionReference'] ?? null;

// Here you would update your database or trigger business logic
// Example: if ($eventType === 'sentForSettlement') { ... }

http_response_code(200);
exit('OK');
