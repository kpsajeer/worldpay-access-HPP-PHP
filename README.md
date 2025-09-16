# Worldpay Access HPP PHP Library

This library provides a PSR-4 compatible PHP client for integrating with Worldpay Access Hosted Payment Pages (HPP).

## Features
- Create Worldpay payment sessions
- Validate payment status
- Secure cURL-based HTTP requests

## Installation
1. Clone or download this repository.
2. Include `lib/Worldpay.php` in your project.

## Usage
```
require_once 'lib/Worldpay.php';

$client = new \Potp\Worldpay\Client([
    'username' => 'your_user',
    'password' => 'your_pass',
    'entity'   => 'your_entity',
    'sandbox'  => true, // or false for production
]);

$paymentData = [
    'transactionReference' => 'ORDER123',
    'amount' => 1000,
    'currency' => 'GBP',
    'description' => 'Test payment',
    // ...other fields as needed
];

$result = $client->createPayment($paymentData, [
    'successURL' => 'https://yourdomain.com/success',
    'failureURL' => 'https://yourdomain.com/failure',
]);

// Validate payment
$isValid = $client->validatePayment($result['paymentUrl']);
```

## Security Notes
- All HTTP requests use cURL with SSL verification enabled.
- No use of dangerous PHP functions (eval, exec, system, etc).
- User input is not directly executed or unserialized.
- Always validate and sanitize any user input before passing to the library.

## License
MIT
