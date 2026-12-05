<?php

return [
    'currency' => env('RENTAL_CURRENCY', 'NPR'),
    'cancellation_hours' => (int) env('RENTAL_CANCELLATION_HOURS', 24),
];
