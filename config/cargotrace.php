<?php

return [
    // Default operational delay threshold for each newly created shipment.
    'delay_threshold_hours' => (int) env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 12),

    // Severity boundaries are configurable for the UAS group scenario.
    'severity_thresholds' => [
        'low_max_hours' => (float) env('CARGOTRACE_SEVERITY_LOW_MAX_HOURS', 6),
        'medium_max_hours' => (float) env('CARGOTRACE_SEVERITY_MEDIUM_MAX_HOURS', 24),
    ],

    // Must be supplied through .env before seeding demo accounts.
    'demo_password' => env('CARGOTRACE_DEMO_PASSWORD'),
];
