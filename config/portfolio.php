<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Featured Hero Image (Flagship Showcase)
    |--------------------------------------------------------------------------
    | Data source for the top-level hero section. Must not be reused in items.
    */
    'featured' => [
        'title' => 'Noir & Light',
        'location' => 'Paris',
        'year' => '2026',
        'credit' => 'Flagship Editorial',
        'image' => 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=2000&q=80',
    ],

    /*
    |--------------------------------------------------------------------------
    | Portfolio Items (Single Source of Truth)
    |--------------------------------------------------------------------------
    | Deterministic dataset for the two-column parallax gallery.
    | 'column' => 'a' assigns to slow column (-0.15), 'b' to fast column (-0.70).
    */
    'items' => [
        [
            'id' => 1,
            'title' => 'Noir in Paris',
            'location' => 'France',
            'year' => '2025',
            'column' => 'a',
            'image' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=800&q=80',
            'aspect' => '4/5',
        ],
        [
            'id' => 2,
            'title' => 'Brutalist Concrete',
            'location' => 'Berlin',
            'year' => '2024',
            'column' => 'b',
            'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
            'aspect' => '4/5',
        ],
        [
            'id' => 3,
            'title' => 'Oceanic Study',
            'location' => 'Iceland',
            'year' => '2026',
            'column' => 'a',
            'image' => 'https://images.unsplash.com/photo-1476611317561-60117649dd94?auto=format&fit=crop&w=800&q=80',
            'aspect' => '4/5',
        ],
        [
            'id' => 4,
            'title' => 'Urban Decay',
            'location' => 'Tokyo',
            'year' => '2023',
            'column' => 'b',
            'image' => 'https://images.unsplash.com/photo-1519501025264-65ba15a82390?auto=format&fit=crop&w=800&q=80',
            'aspect' => '4/5',
        ],
        [
            'id' => 5,
            'title' => 'Silent Peaks',
            'location' => 'Swiss Alps',
            'year' => '2024',
            'column' => 'a',
            'image' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=800&q=80',
            'aspect' => '4/5',
        ],
        [
            'id' => 6,
            'title' => 'Midnight Sun',
            'location' => 'Norway',
            'year' => '2025',
            'column' => 'b',
            'image' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=800&q=80',
            'aspect' => '4/5',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Founders Profiles
    |--------------------------------------------------------------------------
    | Dataset used by PortfolioController@about for the /about route.
    */
    'founders' => [
        [
            'name' => 'Albrecht Güss',
            'role' => 'Vision Director',
            'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=80',
        ],
        [
            'name' => 'Elara Bjourdan',
            'role' => 'Lead Photographer',
            'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80',
        ],
    ],
];
