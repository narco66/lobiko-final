<?php

namespace App\Enums;

enum PaymentGateway: string
{
    case AIRTEL_MONEY = 'airtel_money';
    case MTN_MOMO     = 'mtn_momo';
    case GIMAC        = 'gimac';
    case CARD         = 'carte_bancaire';
    case WALLET       = 'portefeuille';

    public function label(): string
    {
        return match($this) {
            self::AIRTEL_MONEY => 'Airtel Money',
            self::MTN_MOMO     => 'MTN Mobile Money',
            self::GIMAC        => 'GIMAC',
            self::CARD         => 'Carte bancaire',
            self::WALLET       => 'Portefeuille LOBIKO',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::AIRTEL_MONEY => 'airtel',
            self::MTN_MOMO     => 'mtn',
            self::GIMAC        => 'gimac',
            self::CARD         => 'credit-card',
            self::WALLET       => 'wallet',
        };
    }

    public function currency(): string
    {
        return 'XAF';
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function mobileMoneyGateways(): array
    {
        return [self::AIRTEL_MONEY, self::MTN_MOMO];
    }
}
