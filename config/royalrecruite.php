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

    // Request limits per minute. The rate limiter stops spam on public forms.
    'rate_limits' => [
        'join_form' => 5,       // public join chapter requests
        'forum_writes' => 20,   // post and comment make, edit, delete
        'forum_votes' => 60,    // vote toggles
    ],
];
