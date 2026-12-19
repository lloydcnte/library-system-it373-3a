<?php

return [
    // Default number of days a book can be borrowed.
    'loan_days' => (int) env('LIBRARY_LOAN_DAYS', 7),

    // Fine charged for each day a book is overdue (PHP).
    'fine_per_day' => (float) env('LIBRARY_FINE_PER_DAY', 5),
];
