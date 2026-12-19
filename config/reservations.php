<?php

return [
    'opens_at' => env('RESERVATIONS_OPENS_AT', '07:30'),
    'closes_at' => env('RESERVATIONS_CLOSES_AT', '20:00'),
    'slot_interval_minutes' => 30,
    'duration_minutes' => (int) env('RESERVATION_DURATION_MINUTES', 60),
    'max_party_size' => 12,
    'blocking_states' => ['PENDIENTE', 'CONFIRMADA'],
];
