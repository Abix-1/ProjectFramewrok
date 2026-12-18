<?php

namespace Database\Seeders;

use App\Models\PortfolioItem;
use Illuminate\Database\Seeder;

class PortfolioItemSeeder extends Seeder
{
    public function run(): void
    {
        if (PortfolioItem::query()->exists()) {
            return;
        }

        $featured = config('portfolio.featured', []);

        PortfolioItem::query()->create([
            'title' => $featured['title'] ?? 'Featured Project',
            'location' => $featured['location'] ?? '',
            'year' => $featured['year'] ?? now()->format('Y'),
            'column' => 'a',
            'image' => $featured['image'] ?? '',
            'aspect' => '4/5',
            'is_featured' => true,
            'credit' => $featured['credit'] ?? 'Featured Editorial',
            'coordinates' => $featured['coordinates'] ?? '',
            'sort_order' => 0,
        ]);

        foreach (config('portfolio.items', []) as $index => $item) {
            PortfolioItem::query()->create([
                'title' => $item['title'],
                'location' => $item['location'],
                'year' => $item['year'],
                'column' => $item['column'] ?? 'a',
                'image' => $item['image'],
                'aspect' => $item['aspect'] ?? '4/5',
                'is_featured' => false,
                'sort_order' => $index + 1,
            ]);
        }
    }
}
