<?php

return [
    'server_key'    => env('MIDTRANS_SERVER_KEY'),
    'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    // QRIS kedaluwarsa dalam 15 menit (sesuai SRS)
    'expiry_menit'  => 15,
];
