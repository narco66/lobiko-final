<?php

namespace App\DTO;

use App\Enums\PaymentGateway;

readonly class PaymentDTO
{
    public function __construct(
        public int     $userId,
        public float   $amount,
        public string  $currency,
        public string  $gateway,
        public string  $payableType,
        public int     $payableId,
        public ?string $phoneNumber   = null,
        public ?string $description   = null,
        public array   $metadata      = [],
    ) {}

    public static function fromRequest(array $data, string $payableType, int $payableId): self
    {
        return new self(
            userId:      $data['user_id'],
            amount:      (float) $data['amount'],
            currency:    $data['currency'] ?? 'XAF',
            gateway:     $data['gateway'],
            payableType: $payableType,
            payableId:   $payableId,
            phoneNumber: $data['phone_number'] ?? null,
            description: $data['description']  ?? null,
            metadata:    $data['metadata']      ?? [],
        );
    }

    public function toArray(): array
    {
        return [
            'user_id'      => $this->userId,
            'amount'       => $this->amount,
            'currency'     => $this->currency,
            'gateway'      => $this->gateway,
            'payable_type' => $this->payableType,
            'payable_id'   => $this->payableId,
            'phone_number' => $this->phoneNumber,
            'description'  => $this->description,
            'metadata'     => $this->metadata,
        ];
    }
}
