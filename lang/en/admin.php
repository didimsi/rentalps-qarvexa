<?php

return [

    'context' => [
        'default_admin' => 'Arena Admin',
        'role_super_admin' => 'Super Admin',
        'shift_day' => 'Day Shift',
        'shift_day_short' => 'Day',
        'shift_night' => 'Night Shift',
        'shift_night_short' => 'Night',
        'closed_today' => 'Closed today',
        'closed' => 'Closed',
    ],

    'days' => [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ],

    'status' => [
        'unit' => [
            'ready' => 'Available',
            'maintenance' => 'Maintenance',
        ],
        'reservation' => [
            'pending' => 'Awaiting Check-In',
            'checked_in' => 'Checked In',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            'no_show' => 'No Show',
        ],
        'payment' => [
            'unpaid' => 'Unpaid',
            'dp' => 'Deposit Paid',
            'paid' => 'Paid',
        ],
    ],

    'channel' => [
        'online' => 'Online App',
        'walk_in' => 'Walk-In QR',
    ],

    'settings' => [
        'saved' => 'System settings saved successfully.',
        'password_saved' => 'Password updated successfully.',
        'password_mismatch' => 'The current password does not match.',
    ],

    'auth' => [
        'idle_logout' => 'Your session ended due to inactivity. Please sign in again.',
    ],

];
