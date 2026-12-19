<?php

return [
    'driver' => env('PAYMENT_GATEWAY', 'none'),
    'currency' => env('PAYMENT_CURRENCY', 'COP'),
    'providers' => [
        'wompi' => [
            'adapter' => null,
            'credentials' => [
                'public_key' => env('WOMPI_PUBLIC_KEY'),
                'private_key' => env('WOMPI_PRIVATE_KEY'),
                'events_secret' => env('WOMPI_EVENTS_SECRET'),
                'integrity_secret' => env('WOMPI_INTEGRITY_SECRET'),
            ],
        ],
        'mercadopago' => [
            'adapter' => null,
            'credentials' => [
                'access_token' => env('MERCADOPAGO_ACCESS_TOKEN'),
                'webhook_secret' => env('MERCADOPAGO_WEBHOOK_SECRET'),
            ],
        ],
        'epayco' => [
            'adapter' => null,
            'credentials' => [
                'public_key' => env('EPAYCO_PUBLIC_KEY'),
                'private_key' => env('EPAYCO_PRIVATE_KEY'),
                'p_cust_id_cliente' => env('EPAYCO_CUSTOMER_ID'),
                'p_key' => env('EPAYCO_P_KEY'),
            ],
        ],
    ],
];
