<?php

namespace App\Services\Payment;

use App\Services\Payment\Contracts\GatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AirtelMoneyGateway implements GatewayInterface
{
    private string $baseUrl;
    private string $clientId;
    private string $clientSecret;
    private string $country;
    private string $currency;

    public function __construct()
    {
        $this->baseUrl      = config('services.airtel_money.base_url', 'https://openapi.airtel.africa');
        $this->clientId     = config('services.airtel_money.client_id', '');
        $this->clientSecret = config('services.airtel_money.client_secret', '');
        $this->country      = config('services.airtel_money.country', 'CG');
        $this->currency     = config('services.airtel_money.currency', 'XAF');
    }

    private function getAccessToken(): ?string
    {
        $response = Http::post("{$this->baseUrl}/auth/oauth2/token", [
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type'    => 'client_credentials',
        ]);

        if ($response->successful()) {
            return $response->json('access_token');
        }

        Log::error('Airtel Money token error', ['response' => $response->body()]);
        return null;
    }

    public function initiate(array $params): array
    {
        $token     = $this->getAccessToken();
        $reference = 'LBK-' . strtoupper(Str::random(10));

        if (!$token) {
            return ['error' => 'Impossible d\'obtenir un token Airtel Money.'];
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Country'     => $this->country,
            'X-Currency'    => $this->currency,
            'Content-Type'  => 'application/json',
        ])->post("{$this->baseUrl}/merchant/v2/payments/", [
            'reference'   => $reference,
            'subscriber'  => ['country' => $this->country, 'currency' => $this->currency, 'msisdn' => ltrim($params['phone'], '+')],
            'transaction' => ['amount' => $params['amount'], 'country' => $this->country, 'currency' => $this->currency, 'id' => $params['internal_reference']],
        ]);

        if ($response->successful() && $response->json('status.code') === '200') {
            return ['reference' => $reference, 'status' => 'pending'];
        }

        Log::error('Airtel Money initiate error', ['response' => $response->body()]);
        return ['error' => 'Échec de l\'initiation du paiement Airtel Money.'];
    }

    public function verify(string $gatewayReference): array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return ['status' => 'pending'];
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'X-Country'     => $this->country,
            'X-Currency'    => $this->currency,
        ])->get("{$this->baseUrl}/standard/v1/payments/{$gatewayReference}");

        if ($response->successful()) {
            $code = $response->json('status.code', '');
            return [
                'status' => match($code) { '200' => 'success', 'TS' => 'success', 'TF' => 'failed', default => 'pending' },
                'raw'    => $response->json(),
            ];
        }

        return ['status' => 'pending'];
    }
}
