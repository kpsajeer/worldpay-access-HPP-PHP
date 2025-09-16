<?php
// Example: worldpay/payment_process.example.php
require_once __DIR__ . '/lib/Worldpay.php';
use Potp\Worldpay\Client;

// Load config from a secure location
$config = [
    'username' => 'your_user',
    'password' => 'your_pass',
    'entity'   => 'your_entity',
    'sandbox'  => true,
];
$client = new Client($config);

// Prepare payment data (normally from your checkout form/session)
$paymentData = [
    'transactionReference' => uniqid('txn_'),
    'narrative'            => 'Order #12345',
    'amount'               => 1000, // in minor units (e.g., pence)
    'currency'             => 'GBP',
    'description'          => 'Booking for event',
    'billingAddressName'   => 'John Doe',
    'billingAddress'       => [
        'firstName'   => 'John',
        'lastName'    => 'Doe',
        'address1'    => '123 Main St',
        'address2'    => '',
        'city'        => 'London',
        'state'       => '',
        'postalCode'  => 'W1A 1AA',
        'countryCode' => 'GB',
    ],
    'riskData' => [
        'shipping' => [
            'firstName' => 'John',
            'lastName'  => 'Doe',
            'address'   => [
                'city'       => 'London',
                'state'      => '',
                'address1'   => '123 Main St',
                'address2'   => '',
                'countryCode'=> 'GB',
                'postalCode' => 'W1A 1AA',
            ],
            'email'     => 'john@example.com',
            'method'    => 'digital',
            'timeFrame' => 'electronic',
        ]
    ]
];

// Define result URLs for Worldpay to redirect after payment
$resultURLs = [
    'successURL' => 'https://yourdomain.com/worldpay/result.php?status=success',
    'pendingURL' => 'https://yourdomain.com/worldpay/result.php?status=pending',
    'failureURL' => 'https://yourdomain.com/worldpay/result.php?status=failure',
    'errorURL'   => 'https://yourdomain.com/worldpay/result.php?status=error',
    'cancelURL'  => 'https://yourdomain.com/worldpay/result.php?status=cancel',
    'expiryURL'  => 'https://yourdomain.com/worldpay/result.php?status=expiry',
];

// Create payment
$response = $client->createPayment($paymentData, $resultURLs);

// Handle response
if (!empty($response['http_code']) && $response['http_code'] === 201 && !empty($response['redirectURL'])) {
    // Redirect user to Worldpay payment page
    header('Location: ' . $response['redirectURL']);
    exit;
} else {
    // Show error
    echo 'Payment initiation failed:';
    echo '<pre>' . print_r($response, true) . '</pre>';
}
