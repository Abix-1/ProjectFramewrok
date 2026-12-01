<?php

namespace App\Services;

use Illuminate\Support\Facades\App;
use InvalidArgumentException;

class PortfolioService
{
    /**
     * Retrieve the featured flagship hero entry.
     *
     * @return array<string, mixed>
     */
    public function getFeatured(): array
    {
        return config('portfolio.featured', []);
    }

    /**
     * Retrieve portfolio items segregated into Column A (slow) and Column B (fast).
     *
     * @return array{columnA: array<int, array<string, mixed>>, columnB: array<int, array<string, mixed>>}
     */
    public function getColumns(): array
    {
        $featured = $this->getFeatured();
        $items = config('portfolio.items', []);

        $columnA = array_values(array_filter(
            $items,
            fn (array $item): bool => ($item['column'] ?? 'a') === 'a'
        ));

        $columnB = array_values(array_filter(
            $items,
            fn (array $item): bool => ($item['column'] ?? 'a') === 'b'
        ));

        if (App::environment(['local', 'testing', 'staging'])) {
            $this->validatePortfolioData($featured, $columnA, $columnB);
        }

        return [
            'columnA' => $columnA,
            'columnB' => $columnB,
        ];
    }

    /**
     * Retrieve studio founder profiles.
     *
     * @return array<int, array<string, string>>
     */
    public function getFounders(): array
    {
        return config('portfolio.founders', []);
    }

    /**
     * Developer guardrail assertion method.
     * Throws an InvalidArgumentException in non-production environments if schema constraints are violated.
     *
     * @param  array<string, mixed>  $featured
     * @param  array<int, array<string, mixed>>  $columnA
     * @param  array<int, array<string, mixed>>  $columnB
     */
    public function validatePortfolioData(array $featured, array $columnA, array $columnB): void
    {
        $requiredKeys = ['id', 'title', 'location', 'year', 'column', 'image'];
        $featuredImage = $featured['image'] ?? null;

        foreach (array_merge($columnA, $columnB) as $index => $item) {
            foreach ($requiredKeys as $key) {
                if (! array_key_exists($key, $item) || empty($item[$key])) {
                    throw new InvalidArgumentException(
                        "Portfolio item at index [{$index}] is missing required key: '{$key}'."
                    );
                }
            }

            if ($featuredImage && $item['image'] === $featuredImage) {
                throw new InvalidArgumentException(
                    "Portfolio item ID [{$item['id']}] reuses the hero image URL. Featured image must be unique."
                );
            }
        }

        $countA = count($columnA);
        $countB = count($columnB);
        $diff = abs($countA - $countB);

        if ($diff > 2) {
            throw new InvalidArgumentException(
                "Imbalanced portfolio columns! Column A has {$countA} items, Column B has {$countB} items. Difference ({$diff}) exceeds maximum tolerance of 2."
            );
        }
    }
}
