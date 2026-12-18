<?php

namespace App\Services;

use App\Models\PortfolioItem;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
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
        $items = $this->databaseItems();

        if ($items === null) {
            return config('portfolio.featured', []);
        }

        $featured = $items->firstWhere('is_featured', true) ?? $items->first();

        if (! $featured) {
            return config('portfolio.featured', []);
        }

        return [
            'id' => $featured->id,
            'title' => $featured->title,
            'location' => $featured->location,
            'year' => $featured->year,
            'credit' => $featured->credit ?: 'Featured Editorial',
            'coordinates' => $featured->coordinates ?: '',
            'image' => $featured->imageUrl(),
        ];
    }

    /**
     * Retrieve portfolio items segregated into Column A (slow) and Column B (fast).
     *
     * @return array{columnA: array<int, array<string, mixed>>, columnB: array<int, array<string, mixed>>}
     */
    public function getColumns(): array
    {
        $databaseItems = $this->databaseItems();

        if ($databaseItems === null) {
            $featured = $this->getFeatured();
            $items = config('portfolio.items', []);
        } else {
            $featured = [];
            $items = $databaseItems
                ->reject(fn (PortfolioItem $item): bool => $item->is_featured)
                ->map(fn (PortfolioItem $item): array => $this->toPortfolioArray($item))
                ->all();
        }

        $columnA = array_values(array_filter(
            $items,
            fn (array $item): bool => ($item['column'] ?? 'a') === 'a'
        ));

        $columnB = array_values(array_filter(
            $items,
            fn (array $item): bool => ($item['column'] ?? 'a') === 'b'
        ));

        if ($databaseItems === null && App::environment(['local', 'testing', 'staging'])) {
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
     * Return database records when the portfolio table has been migrated.
     * A null value means the table is not available yet; an empty collection is a valid empty portfolio.
     *
     * @return \Illuminate\Database\Eloquent\Collection<int, PortfolioItem>|null
     */
    private function databaseItems(): ?\Illuminate\Database\Eloquent\Collection
    {
        if (! Schema::hasTable('portfolio_items')) {
            return null;
        }

        return PortfolioItem::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * @return array<string, mixed>
     */
    private function toPortfolioArray(PortfolioItem $item): array
    {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'location' => $item->location,
            'year' => $item->year,
            'column' => $item->column,
            'image' => $item->imageUrl(),
            'aspect' => $item->aspect,
        ];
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
