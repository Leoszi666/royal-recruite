<?php

return [
    // Model Royal Enfield untuk select form (join & aktivasi)
    'bike_models' => [
        'Bullet 350',
        'Classic 350',
        'Guerrilla 450',
        'Hunter 350',
        'Himalayan 450',
        'Meteor 350',
        'Interceptor 650',
        'Super Meteor 650',
        'Shotgun 650',
    ],

    // Batas request per menit (anti spam; PRD §9: rate limit form publik)
    'rate_limits' => [
        'join_form' => 5,       // pengajuan gabung chapter (publik)
        'forum_writes' => 20,   // buat/edit/hapus post & komentar
        'forum_votes' => 60,    // toggle vote
    ],
];
