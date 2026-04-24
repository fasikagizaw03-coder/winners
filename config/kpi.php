<?php

return [

    /*
    | All KPI calendar logic (which day is "today", locking future days) uses this timezone.
    */
    'timezone' => env('KPI_TIMEZONE', 'Africa/Addis_Ababa'),

    /*
    | Week start for the entry grid: 0 = Sunday, 1 = Monday (ISO week).
    */
    'week_starts_on' => (int) env('KPI_WEEK_STARTS_ON', 1),
];
