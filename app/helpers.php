<?php

use App\Enums\PaymentGateway;

if (! function_exists('lobiko_config')) {
    function lobiko_config(string $key, mixed $default = null): mixed
    {
        return config("lobiko.{$key}", $default);
    }
}

if (! function_exists('format_currency')) {
    function format_currency(int|float $amount, string $currency = 'FCFA'): string
    {
        return number_format($amount, 0, ',', ' ') . ' ' . $currency;
    }
}

if (! function_exists('lobiko_invoice_number')) {
    function lobiko_invoice_number(int $sequence, ?string $date = null): string
    {
        $date    = $date ?? now()->format('Y-m');
        $prefix  = config('lobiko.invoice.prefix', 'LOBIKO-FACT');
        return sprintf('%s-%s-%06d', $prefix, $date, $sequence);
    }
}

if (! function_exists('congo_cities')) {
    function congo_cities(): array
    {
        return config('lobiko.cities', []);
    }
}

if (! function_exists('lobiko_commission_rate')) {
    function lobiko_commission_rate(string $type = 'default'): float
    {
        $key = match($type) {
            'teleconsultation' => 'commissions.teleconsultation_rate',
            'laboratory'       => 'commissions.laboratory_rate',
            'pharmacy'         => 'commissions.pharmacy_rate',
            'insurance'        => 'commissions.insurance_rate',
            default            => 'commissions.default_rate',
        };
        return (float) config("lobiko.{$key}", 0.10);
    }
}

if (! function_exists('payment_gateway_label')) {
    function payment_gateway_label(string $gateway): string
    {
        try {
            return PaymentGateway::from($gateway)->label();
        } catch (\ValueError) {
            return ucwords(str_replace('_', ' ', $gateway));
        }
    }
}

if (! function_exists('user_role_label')) {
    function user_role_label(string $role): string
    {
        return match($role) {
            'super_admin'        => 'Super Administrateur',
            'admin_systeme'      => 'Administrateur Système',
            'admin_financier'    => 'Administrateur Financier',
            'patient'            => 'Patient',
            'medecin'            => 'Médecin',
            'structure_medicale' => 'Structure Médicale',
            'laboratoire'        => 'Laboratoire',
            'pharmacie'          => 'Pharmacie',
            'assurance'          => 'Assurance',
            'agent_agree'        => 'Agent Agréé',
            'support_client'     => 'Support Client',
            'regulateur_sante'   => 'Régulateur Santé',
            default              => ucwords(str_replace('_', ' ', $role)),
        };
    }
}

if (! function_exists('active_route')) {
    function active_route(string|array $route, string $class = 'active'): string
    {
        $routes = (array) $route;
        foreach ($routes as $r) {
            if (request()->routeIs($r)) {
                return $class;
            }
        }
        return '';
    }
}

if (! function_exists('lobiko_avatar')) {
    function lobiko_avatar(string $name, int $size = 40): string
    {
        $initials = collect(explode(' ', $name))
            ->map(fn($w) => strtoupper(substr($w, 0, 1)))
            ->take(2)
            ->implode('');
        return "https://ui-avatars.com/api/?name={$initials}&size={$size}&background=0ea5e9&color=fff&bold=true";
    }
}

if (! function_exists('time_ago')) {
    function time_ago(\Carbon\Carbon|string $date): string
    {
        $carbon = $date instanceof \Carbon\Carbon ? $date : \Carbon\Carbon::parse($date);
        return $carbon->locale('fr')->diffForHumans();
    }
}
