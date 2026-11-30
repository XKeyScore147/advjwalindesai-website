<?php
/**
 * Office & contact information (verified from the previous website).
 * Only publish details that have been confirmed by the owner.
 */

defined('APP_ROOT') || exit('No direct access.');

return [
    'offices' => [
        [
            'name'          => 'Ahmedabad',
            'label'         => 'Chambers',
            'address_lines' => [
                '5/C, Vardan Exclusive',
                'Near Lakhudi Circle',
                'Navrangpura',
                'Ahmedabad — 380009',
                'Gujarat, India',
            ],
            // Structured address for schema.org
            'street'   => '5/C, Vardan Exclusive, Near Lakhudi Circle, Navrangpura',
            'locality' => 'Ahmedabad',
            'region'   => 'Gujarat',
            'postcode' => '380009',
            'country'  => 'IN',
            'map_query'=> 'Vardan Exclusive, Lakhudi Circle, Navrangpura, Ahmedabad 380009',
            'map_url'  => null, // Optionally paste an exact Google Maps share link.
            // Office timings were not published on the previous website.
            // Add e.g. ['Monday – Friday', '10:00 – 18:00'] once confirmed.
            'hours'    => [],
        ],
    ],
    'phones' => [
        ['label' => 'Mobile', 'display' => '+91 94295 19002', 'number' => '+919429519002'],
        ['label' => 'Office', 'display' => '079 3589 4403',   'number' => '+917935894403'],
    ],
    'emails' => [
        ['label' => 'General', 'address' => 'zerohourlegal@gmail.com'],
    ],
];
