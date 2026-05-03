<?php

namespace App\Services\Payment;

use App\Services\Payment\Contracts\GatewayInterface;
use InvalidArgumentException;

class GatewayManager
{
    private static array $drivers = [
        'mtn_momo'     => MtnMomoGateway::class,
        'airtel_money' => AirtelMoneyGateway::class,
        'orange_money' => OrangeMoneyGateway::class,
    ];

    public static function driver(string $gateway): GatewayInterface
    {
        $class = self::$drivers[$gateway] ?? null;

        if (!$class) {
            throw new InvalidArgumentException("Gateway [{$gateway}] non supporté.");
        }

        return new $class();
    }

    public static function supported(): array
    {
        return array_keys(self::$drivers);
    }

    public static function labels(): array
    {
        return [
            'mtn_momo'     => 'MTN Mobile Money',
            'airtel_money' => 'Airtel Money',
            'orange_money' => 'Orange Money',
        ];
    }
}
