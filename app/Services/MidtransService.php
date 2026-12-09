<?php

namespace App\Services;

/**
 * Thin client for the Midtrans Snap and Status APIs (FR-038).
 */
class MidtransService
{
    private \Config\Midtrans $config;

    public function __construct()
    {
        $this->config = config('Midtrans');
    }

    /**
     * Midtrans is used only when both keys are set; otherwise payments stay simulated.
     */
    public function isEnabled(): bool
    {
        return $this->config->serverKey !== '' && $this->config->clientKey !== '';
    }

    public function clientKey(): string
    {
        return $this->config->clientKey;
    }

    public function snapJsUrl(): string
    {
        return $this->config->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    /**
     * Create a Snap transaction for one payment attempt and return its token.
     *
     * @param array $booking booking with customer_name, customer_email and expired_at
     * @param array $payment payment with payment_reference and amount
     */
    public function createSnapToken(array $booking, array $payment): string
    {
        // Midtrans stops accepting the payment when the booking's payment deadline passes.
        $minutesLeft = max(1, (int) ceil((strtotime($booking['expired_at']) - time()) / 60));

        $response = $this->request('POST', $this->snapBaseUrl() . '/snap/v1/transactions', [
            'transaction_details' => [
                'order_id'     => $payment['payment_reference'],
                'gross_amount' => (int) $payment['amount'],
            ],
            'customer_details' => [
                'first_name' => $booking['customer_name'],
                'email'      => $booking['customer_email'],
            ],
            'expiry' => [
                'start_time' => date('Y-m-d H:i:s O'),
                'unit'       => 'minutes',
                'duration'   => $minutesLeft,
            ],
        ]);

        if (empty($response['token'])) {
            $errors = implode('; ', (array) ($response['error_messages'] ?? ['no token in response']));
            throw new \RuntimeException('Midtrans Snap error: ' . $errors);
        }
        return $response['token'];
    }

    /**
     * Ask Midtrans for the current status of a transaction (GET Status API).
     */
    public function getStatus(string $orderId): array
    {
        return $this->request('GET', $this->apiBaseUrl() . '/v2/' . rawurlencode($orderId) . '/status');
    }

    public function hasSignatureKey(): bool
    {
        return $this->config->signatureKey !== '';
    }

    /**
     * signature_key = SHA512(order_id + status_code + gross_amount + Signature Secret Key)
     */
    public function isValidSignature(array $data): bool
    {
        if (!$this->hasSignatureKey() || empty($data['signature_key'])) {
            return false;
        }
        $expected = hash('sha512', ($data['order_id'] ?? '') . ($data['status_code'] ?? '')
            . ($data['gross_amount'] ?? '') . $this->config->signatureKey);
        return hash_equals($expected, (string) $data['signature_key']);
    }

    /**
     * Map a Midtrans transaction to our payment status: paid, pending, failed, expired or null (unknown).
     */
    public static function mapStatus(array $status): ?string
    {
        $fraud = $status['fraud_status'] ?? 'accept';

        switch ($status['transaction_status'] ?? '') {
            case 'settlement':
                return 'paid';
            case 'capture':
                return $fraud === 'accept' ? 'paid' : 'pending';
            case 'pending':
                return 'pending';
            case 'expire':
                return 'expired';
            case 'deny':
            case 'cancel':
            case 'failure':
                return 'failed';
            default:
                return null;
        }
    }

    private function snapBaseUrl(): string
    {
        return $this->config->isProduction ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';
    }

    private function apiBaseUrl(): string
    {
        return $this->config->isProduction ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }

    private function request(string $method, string $url, ?array $body = null): array
    {
        $client = \Config\Services::curlrequest(['timeout' => 15, 'http_errors' => false], null, null, false);

        $options = ['headers' => [
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
            'Authorization' => 'Basic ' . base64_encode($this->config->serverKey . ':'),
        ]];
        if ($body !== null) {
            $options['body'] = json_encode($body);
        }

        $response = $client->request($method, $url, $options);
        $data = json_decode((string) $response->getBody(), true);
        if (!is_array($data)) {
            throw new \RuntimeException('Unexpected response from Midtrans (HTTP ' . $response->getStatusCode() . ').');
        }
        return $data;
    }
}
