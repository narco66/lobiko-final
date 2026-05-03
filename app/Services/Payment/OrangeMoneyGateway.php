<?php

namespace App\Services\Payment;

use App\Services\Payment\Contracts\GatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrangeMoneyGateway implements GatewayInterface
{
    private string $baseUrl;
    private string $clientId;
    private string $clientSecret;
    private string $currency;

    public function __construct()
    {
        $this->baseUrl      = config('services.orange_money.base_url', 'https://api.orange.com/orange-money-webpay/dev/v1');
        $this->clientId     = config('services.orange_money.client_id', '');
        $this->clientSecret = config('services.orange_money.client_secret', '');
        $this->currency     = config('services.orange_money.currency', 'XAF');
    }

    private function getAccessToken(): ?string
    {
        $credentials = base64_encode("{$this->clientId}:{$this->clientSecret}");

        $response = Http::withHeaders([
            'Authorization' => "Basic {$credentials}",
            'Content-Type'  => 'application/x-www-form-urlencoded',
        ])->asForm()->post('https://api.orange.com/oauth/v3/token', [
            'grant_type' => 'client_credentials',
        ]);

        if ($response->successful()) {
            return $response->json('access_token');
        }

        Log::error('Orange Money token error', ['response' => $response->body()]);
        return null;
    }

    public function initiate(array $params): array
    {
        $token     = $this->getAccessToken();
        $reference = 'LBK-OM-' . strtoupper(Str::random(8));

        if (!$token) {
            return ['error' => 'Impossible d\'obtenir un token Orange Money.'];
        }

        $callbackUrl = route('payment.callback', ['gateway' => 'orange_money']);

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
            'Content-Type'  => 'application/json',
        ])->post("{$this->baseUrl}/webpayment", [
            'merchant_key'    => $this->clientId,
            'currency'        => $this->currency,
            'order_id'        => $params['internal_reference'],
            'amount'          => $params['amount'],
            'return_url'      => $callbackUrl,
            'cancel_url'      => $callbackUrl . '?status=cancelled',
            'notif_url'       => route('payment.webhook', ['gateway' => 'orange_money']),
            'lang'            => 'fr',
            'reference'       => $reference,
        ]);

        if ($response->successful()) {
            $payUrl = $response->json('payment_url');
            return ['reference' => $reference, 'redirect_url' => $payUrl, 'status' => 'redirect'];
        }

        Log::error('Orange Money initiate error', ['response' => $response->body()]);
        return ['error' => 'Échec de l\'initiation du paiement Orange Money.'];
    }

    public function verify(string $gatewayReference): array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return ['status' => 'pending'];
        }

        $response = Http::withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->get("{$this->baseUrl}/transactionstatus", [
            'order_id' => $gatewayReference,
        ]);

        if ($response->successful()) {
            $status = $response->json('status', '');
            return [
                'status' => match(strtolower($status)) { 'successful', 'completed' => 'success', 'failed', 'expired' => 'failed', default => 'pending' },
                'raw'    => $response->json(),
            ];
        }

        return ['status' => 'pending'];
    }
}
