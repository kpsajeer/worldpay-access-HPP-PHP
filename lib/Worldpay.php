<?php
namespace Potp\Worldpay;

/**
 * PSR-4 compatible Worldpay Access API client
 *
 * Usage:
 *   $client = new \Potp\Worldpay\Client([
 *     'username' => 'your_user',
 *     'password' => 'your_pass',
 *     'entity'   => 'your_entity',
 *     'sandbox'  => true,
 *     'base_url' => null, // optional
 *   ]);
 *   $result = $client->createPayment($paymentData);
 *   $isValid = $client->validatePayment($paymentUrl);
 */
class Client
{
    protected string $username;
    protected string $password;
    protected string $merchantEntity;
    protected string $baseUrl;
    protected array $defaultHeaders = [];
    protected array $resultURLs     = [];

    public function __construct(array $config)
    {
        $this->username       = $config['username'] ?? '';
        $this->password       = $config['password'] ?? '';
        $this->merchantEntity = $config['entity'] ?? '';
        $sandbox              = $config['sandbox'] ?? true;
        $this->baseUrl        = $config['base_url'] ?? ($sandbox ? 'https://try.access.worldpay.com' : 'https://access.worldpay.com');
        $this->defaultHeaders = [
            'Content-Type' => 'application/vnd.worldpay.payment_pages-v1.hal+json',
            'Accept'       => 'application/vnd.worldpay.payment_pages-v1.hal+json',
            'User-Agent'   => 'Potp-Worldpay-Client/1.0',
        ];
    }

    /**
     * Create Worldpay payment
     * @param array $paymentData (see README for structure)
     * @param array $resultURLs (successURL, pendingURL, failureURL, errorURL, cancelURL, expiryURL)
     * @return array
     */
    public function createPayment(array $paymentData, array $resultURLs = []): array
    {
        $endpoint = $this->baseUrl . '/payment_pages';
        $payload = [
            'transactionReference' => $paymentData['transactionReference'] ?? null,
            'merchant'             => ['entity' => $this->merchantEntity],
            'narrative'            => [
                'line1' => $paymentData['narrative'] ?? 'Payment',
            ],
            'value'                => [
                'amount'   => (int)($paymentData['amount'] ?? 0),
                'currency' => $paymentData['currency'] ?? 'GBP',
            ],
            'description'          => $paymentData['description'] ?? '',
            'resultURLs'           => $resultURLs,
            'billingAddressName'   => $paymentData['billingAddressName'] ?? null,
            'billingAddress'       => $paymentData['billingAddress'] ?? null,
            'riskData'             => $paymentData['riskData'] ?? null,
        ];
        $payload = self::array_filter_recursive($payload);
        return $this->sendRequest($endpoint, $payload);
    }

    /**
     * Validate payment status
     */
    public function validatePayment(string $url): bool
    {
        $this->defaultHeaders = [
            'Accept'     => 'application/vnd.worldpay.payment-queries-v1.hal+json',
            'User-Agent' => 'Potp-Worldpay-Client/1.0',
        ];
        $response = $this->sendRequest($url, null, 'GET');
        return !empty($response['_embedded']['payments']);
    }

    protected function sendRequest(string $url, ?array $payload = null, string $method = 'POST'): array
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        if (strtoupper($method) === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            $body = $payload === null ? '' : json_encode($payload);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        } else {
            curl_setopt($ch, CURLOPT_HTTPGET, true);
        }
        $headers = [];
        foreach ($this->defaultHeaders as $k => $v) {
            $headers[] = $k . ': ' . $v;
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_USERPWD, $this->username . ':' . $this->password);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        $response = curl_exec($ch);
        $errno    = curl_errno($ch);
        $error    = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($errno) {
            return ['error' => true, 'message' => 'cURL error: ' . $error];
        }
        $decoded = json_decode((string) $response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['http_code' => $httpCode, 'raw' => $response];
        }
        return array_merge(['http_code' => $httpCode], (array) $decoded);
    }

    protected static function array_filter_recursive($input)
    {
        if (!is_array($input)) return $input;
        $out = [];
        foreach ($input as $k => $v) {
            if (is_array($v)) {
                $v = self::array_filter_recursive($v);
                if ($v !== [] && $v !== null) $out[$k] = $v;
            } else {
                if ($v !== null && $v !== '') $out[$k] = $v;
            }
        }
        return $out;
    }
}
