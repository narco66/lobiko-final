<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Application Identity
    |--------------------------------------------------------------------------
    */
    'name'    => 'LOBIKO',
    'slogan'  => 'Votre assistant médical',
    'country' => 'Congo Brazzaville',
    'currency' => 'XAF',
    'currency_symbol' => 'FCFA',
    'timezone' => 'Africa/Brazzaville',

    /*
    |--------------------------------------------------------------------------
    | Cities (Congo Brazzaville)
    |--------------------------------------------------------------------------
    */
    'cities' => [
        'Brazzaville',
        'Pointe-Noire',
        'Dolisie',
        'Nkayi',
        'Ouesso',
        'Owando',
        'Impfondo',
        'Sibiti',
        'Madingou',
        'Kindamba',
        'Gamboma',
        'Djambala',
        'Kinkala',
        'Loutété',
        'Mossendjo',
    ],

    /*
    |--------------------------------------------------------------------------
    | Revenue Sharing & Commission Rules
    |--------------------------------------------------------------------------
    | All commission rates are stored as decimals (0.10 = 10%)
    | Never hardcode rates — always read from this config or DB settings
    */
    'commissions' => [
        'default_rate'         => (float) env('LOBIKO_COMMISSION_RATE', 0.10),
        'teleconsultation_rate' => 0.12,
        'laboratory_rate'      => 0.08,
        'pharmacy_rate'        => 0.05,
        'insurance_rate'       => 0.07,
        'min_payout_amount'    => (float) env('LOBIKO_MIN_PAYOUT_AMOUNT', 5000),
    ],

    /*
    |--------------------------------------------------------------------------
    | Payment Gateways
    |--------------------------------------------------------------------------
    */
    'payment_gateways' => [
        'airtel_money' => [
            'enabled'       => true,
            'base_url'      => env('AIRTEL_MONEY_BASE_URL'),
            'client_id'     => env('AIRTEL_MONEY_CLIENT_ID'),
            'client_secret' => env('AIRTEL_MONEY_CLIENT_SECRET'),
            'country'       => env('AIRTEL_MONEY_COUNTRY', 'CG'),
            'currency'      => env('AIRTEL_MONEY_CURRENCY', 'XAF'),
        ],
        'mtn_momo' => [
            'enabled'      => true,
            'base_url'     => env('MTN_MOMO_BASE_URL'),
            'primary_key'  => env('MTN_MOMO_PRIMARY_KEY'),
            'user_id'      => env('MTN_MOMO_USER_ID'),
            'api_key'      => env('MTN_MOMO_API_KEY'),
            'currency'     => env('MTN_MOMO_CURRENCY', 'XAF'),
        ],
        'gimac' => [
            'enabled'     => true,
            'base_url'    => env('GIMAC_BASE_URL'),
            'merchant_id' => env('GIMAC_MERCHANT_ID'),
            'secret_key'  => env('GIMAC_SECRET_KEY'),
        ],
        'card' => [
            'enabled' => true,
        ],
        'wallet' => [
            'enabled' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Invoice Settings
    |--------------------------------------------------------------------------
    */
    'invoice' => [
        'prefix'        => 'LOBIKO-FACT',
        'number_format' => '%s-%s-%06d', // prefix-YYYY-MM-sequence
        'due_days'      => 30,
        'vat_rate'      => 0.18,
        'footer_text'   => 'LOBIKO — Votre assistant médical | www.lobiko.cg',
    ],

    /*
    |--------------------------------------------------------------------------
    | Teleconsultation Settings
    |--------------------------------------------------------------------------
    */
    'teleconsultation' => [
        'token_ttl'          => (int) env('TELECONSULTATION_TOKEN_TTL', 3600),
        'max_waiting_time'   => 1800,
        'webrtc_signaling'   => env('WEBRTC_SIGNALING_URL'),
        'session_duration'   => 3600,
    ],

    /*
    |--------------------------------------------------------------------------
    | User Roles
    |--------------------------------------------------------------------------
    */
    'roles' => [
        'super_admin',
        'admin_systeme',
        'admin_financier',
        'patient',
        'medecin',
        'structure_medicale',
        'laboratoire',
        'pharmacie',
        'assurance',
        'agent_agree',
        'support_client',
        'regulateur_sante',
    ],

    /*
    |--------------------------------------------------------------------------
    | Medical Specialties
    |--------------------------------------------------------------------------
    */
    'specialties' => [
        'Médecine générale',
        'Cardiologie',
        'Dermatologie',
        'Gynécologie-Obstétrique',
        'Pédiatrie',
        'Neurologie',
        'Ophtalmologie',
        'ORL',
        'Orthopédie',
        'Psychiatrie',
        'Pneumologie',
        'Gastroentérologie',
        'Endocrinologie',
        'Rhumatologie',
        'Oncologie',
        'Urologie',
        'Chirurgie générale',
        'Radiologie',
        'Médecine interne',
        'Anesthésiologie',
    ],

    /*
    |--------------------------------------------------------------------------
    | Blood Groups
    |--------------------------------------------------------------------------
    */
    'blood_groups' => ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'],

    /*
    |--------------------------------------------------------------------------
    | Structure Types
    |--------------------------------------------------------------------------
    */
    'structure_types' => [
        'hopital_public'     => 'Hôpital public',
        'clinique_privee'    => 'Clinique privée',
        'centre_sante'       => 'Centre de santé',
        'dispensaire'        => 'Dispensaire',
        'polyclinique'       => 'Polyclinique',
        'maternite'          => 'Maternité',
        'centre_dialyse'     => 'Centre de dialyse',
        'cabinet_medical'    => 'Cabinet médical',
    ],

    /*
    |--------------------------------------------------------------------------
    | Appointment Types
    |--------------------------------------------------------------------------
    */
    'appointment_types' => [
        'presentiel'      => 'Présentiel',
        'teleconsultation' => 'Téléconsultation',
        'urgence'         => 'Urgence',
        'suivi'           => 'Suivi',
        'preventif'       => 'Préventif',
    ],

];
