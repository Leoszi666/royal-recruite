<?php

return [
    // Royal Enfield models for the join and activation form selects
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

    // Landing hero slider slides. Rendered in array order (top = first).
    'hero_slides' => [
        [
            'image_path' => 'assets/moto-himalayan-batch1-and-2.jpg',
            'title' => 'PURE RIDING NUSANTARA',
            'description' => 'Wadah kebersamaan pengendara Royal Enfield lintas kota di Indonesia. Berbagi rute touring, merawat persaudaraan, dan berkendara tanpa sekat dari barat hingga timur Nusantara.',
        ],
        [
            'image_path' => 'assets/hero_sliding_banner_enhanced_16_9.jpeg',
            'title' => 'RIDE THE LONG WAY',
            'description' => 'Rute touring panjang lintas pulau — komunitas siap mengawal, dari Sabang sampai Papua.',
        ],
        [
            'image_path' => 'assets/adventure-thumbnail.jpg',
            'title' => 'BROTHERHOOD ON TWO WHEELS',
            'description' => 'Persaudaraan di atas dua roda — kopdar, sunmori, dan touring bersama se-Indonesia.',
        ],
    ],

    // Membership fee for the first term. Members pay it via QRIS after
    // the join approval; the card is issued once the proof is verified.
    'registration_fee' => 150000,

    // Request limits per minute. The rate limiter stops spam on public forms.
    'rate_limits' => [
        'join_form' => 5,       // public join chapter requests
        'forum_writes' => 20,   // post and comment make, edit, delete
        'forum_votes' => 60,    // vote toggles
    ],
];
