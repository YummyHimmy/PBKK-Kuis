<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Midtrans payment gateway (FR-038). Set these keys in .env:
 *   midtrans.serverKey, midtrans.clientKey, midtrans.signatureKey, midtrans.isProduction
 * While serverKey or clientKey is empty, the built-in payment simulation is used.
 */
class Midtrans extends BaseConfig
{
    public string $serverKey = '';
    public string $clientKey = '';

    /**
     * Signature Secret Key (Midtrans Dashboard > Settings > Access Keys).
     * Used to verify incoming payment notifications. Optional.
     */
    public string $signatureKey = '';

    public bool $isProduction = false;
}
