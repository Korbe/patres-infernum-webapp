<?php

return [
    'name' => 'Patres Infernum',
    'chair' => 'Michael Koloini',
    'street' => 'Stadionstraße 1',
    'city' => '9545 Radenthein',
    'country' => 'Österreich',
    'email' => 'patres.infernum@gmail.com',
    'phones' => ['0677 625 20 991', '0664 24 80 139'],
    'zvr' => env('CLUB_ZVR'),
    'facebook' => 'https://www.facebook.com/patres.infernum/',
    'instagram' => 'https://www.instagram.com/patresinfernum/',

    // Empfänger der Benachrichtigung bei neuen Laufanmeldungen
    'notification_email' => env('CLUB_NOTIFICATION_EMAIL', 'patres.infernum@gmail.com'),

    // GA4-Mess-ID, wird ausschließlich nach Zustimmung im Cookie-Banner geladen
    'analytics_id' => env('GOOGLE_ANALYTICS_ID'),
];
