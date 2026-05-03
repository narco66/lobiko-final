<?php

namespace App\Services\Payment;

use App\Services\Payment\Contracts\GatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MtnMomoGateway implements GatewayInterface
{
    private string $baseUrl;
    private string $primaryKey;
    private string $userId;
    private string $apiKey;
    private string $currency;

    public function __construct()
    {
        $this->baseUrl    = config('services.mtn_momo.base_url', 'https://sandbox.momodeveloper.mtn.com');
        $this->primaryKey = config('services.mtn_momo.primary_key', '');
        $this->userId     = config('services.mtn_momo.user_id', '');
        $this->apiKey     = config('services.mtn_momo.api_key', '');
        $this->currency   = config('services.mtn_momo.currency', 'XAF');
    }

    private function getAccessToken(): ?string
    {
        $credentials = base64_encode("{$this->userId}:{$this->apiKey}");

        $response = Http::withHeaders([
            'Authorization'  => "Basic {$credentials}",
            'Ocp-Apim-Subscription-Key' => $this->primaryKey,
        ])->post("{$this->baseUrl}/collection/token/");

        if ($response->successful()) {
            return $response->json('access_token');
        }

        Log::error('MTN MoMo token error', ['response' => $response->body()]);
        return null;
    }

    public function initiate(array $params): array
    {
        $token     = $this->getAccessToken();
        $reference = Str::uuid()->toString();

        if (!$token) {
            return ['error' => 'Impossible d\'obtenir un token MTN MoMo.'];
        }

        $response = Http::withHeaders([
            'Authorization'             => "Bearer {$token}",
            'X-Reference-Id'            => $reference,
            'X-Target-Environment'      => app()->environment('production') ? 'mtncongo' : 'sandbox',
            'Ocp-Apim-Subscription-Key' => $this->primaryKey,
            'Content-Type'              => 'application/json',
        ])->post("{$this->baseUrl}/collection/v1_0/requesttopay", [
            'amount'       => (string) $params['amount'],
            'currency'     => $this->currency,
            'externalId'   => $params['internal_reference'],
            'payer'        => ['partyIdType' => 'MSISDN', 'partyId' => $params['phone']],
            'payerMessage' => $params['description'] ?? 'Paiement LOBIKO',
            'payeeNote'    => $params['description'] ?? 'Paiement LOBIKO',
        ]);

        if ($response->status() === 202) {
            return ['reference' => $reference, 'status' => 'pending'];
        }

        Log::error('MTN MoMo initiate error', ['response' => $response->body()]);
        return ['error' => 'Échec de l\'initiation du paiement MTN.'];
    }

    public function verify(string $gatewayReference): array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return ['status' => 'pending'];
        }

        $response = Http::withHeaders([
            'Authorization'             => "Bearer {$token}",
            'X-Target-Environment'      => app()->environment('production') ? 'mtncongo' : 'sandbox',
            'Ocp-Apim-Subscription-Key' => $this->primaryKey,
        ])->get("{$this->baseUrl}/collection/v1_0/requesttopay/{$gatewayReference}");

        if ($response->successful()) {
            $status = strtolower($response->json('status', 'pending'));
            return [
                'status'   => match($status) { 'successful' => 'success', 'failed' => 'failed', default => 'pending' },
                'raw'      => $response->json(),
            ];
        }

        return ['status' => 'pending'];
    }
}
