<?php

return [
    'name' => env('CHOIR_NAME', 'St. Cecilia Choir'),
    'tagline' => env('CHOIR_TAGLINE', 'United in Harmony, Singing to the Glory of God.'),
    'location' => env('CHOIR_LOCATION', 'Kampala, Uganda'),
    'mission' => env('CHOIR_MISSION', 'To bring people together through choral music and offer our singing in service of faith and community.'),
    'vision' => env('CHOIR_VISION', 'A welcoming choir community growing in musicianship, fellowship, and joyful song.'),
    'values' => ['Faith', 'Fellowship', 'Discipline', 'Excellence', 'Welcome'],
    'email' => env('CHOIR_CONTACT_EMAIL'),
    'phone' => env('CHOIR_CONTACT_PHONE'),
    'social_links' => [
        'Facebook' => env('CHOIR_FACEBOOK_URL'),
        'Instagram' => env('CHOIR_INSTAGRAM_URL'),
        'YouTube' => env('CHOIR_YOUTUBE_URL'),
    ],
];
