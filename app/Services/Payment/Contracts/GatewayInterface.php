<?php

namespace App\Services\Payment\Contracts;

interface GatewayInterface
{
    /**
     * Initiate a payment and return ['redirect_url' => ..., 'reference' => ...].
     */
    public function initiate(array $params): array;

    /**
     * Verify a payment by gateway reference. Returns ['status' => 'success|failed|pending', ...].
     */
    public function verify(string $gatewayReference): array;
}
