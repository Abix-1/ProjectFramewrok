<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PortfolioItemController extends Controller
{
    public function index(): View
    {
        $items = PortfolioItem::query()
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(12);

        return view('admin.portfolio.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.portfolio.form', [
            'portfolioItem' => null,
            'imageUrl' => '',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['image'] = $this->resolveImage($request);
        unset($data['image_file'], $data['image_url']);

        $portfolioItem = $this->saveItem(null, $data);

        return redirect()
            ->route('admin.portfolio.index')
            ->with('status', "{$portfolioItem->title} was added to the portfolio.");
    }

    public function edit(PortfolioItem $portfolioItem): View
    {
        return view('admin.portfolio.form', [
            'portfolioItem' => $portfolioItem,
            'imageUrl' => Str::startsWith($portfolioItem->image, ['http://', 'https://'])
                ? $portfolioItem->image
                : '',
        ]);
    }

    public function update(Request $request, PortfolioItem $portfolioItem): RedirectResponse
    {
        $data = $this->validatedData($request, $portfolioItem);
        $previousImage = $portfolioItem->image;
        $data['image'] = $this->resolveImage($request, $portfolioItem);
        unset($data['image_file'], $data['image_url']);

        $portfolioItem = $this->saveItem($portfolioItem, $data);

        if ($previousImage !== $portfolioItem->image) {
            $this->deleteStoredImage($previousImage);
        }

        return redirect()
            ->route('admin.portfolio.index')
            ->with('status', "{$portfolioItem->title} was updated.");
    }

    public function destroy(PortfolioItem $portfolioItem): RedirectResponse
    {
        $wasFeatured = $portfolioItem->is_featured;
        $image = $portfolioItem->image;

        DB::transaction(function () use ($portfolioItem, $wasFeatured): void {
            $portfolioItem->delete();

            if ($wasFeatured) {
                $replacement = PortfolioItem::query()
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->first();

                $replacement?->update(['is_featured' => true]);
            }
        });

        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.portfolio.index')
            ->with('status', 'The portfolio item was deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?PortfolioItem $portfolioItem = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'year' => ['required', 'digits:4'],
            'column' => ['required', 'in:a,b'],
            'aspect' => ['required', 'regex:/^\d+\/\d+$/', 'max:16'],
            'credit' => ['nullable', 'string', 'max:255'],
            'coordinates' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if (! $portfolioItem && ! $request->hasFile('image_file') && blank($data['image_url'] ?? null)) {
            throw ValidationException::withMessages([
                'image_url' => 'Upload an image or enter an image URL.',
            ]);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = $data['sort_order'] ?? (PortfolioItem::query()->max('sort_order') + 1);

        return $data;
    }

    private function resolveImage(Request $request, ?PortfolioItem $portfolioItem = null): string
    {
        if ($imageFile = $request->file('image_file')) {
            return $imageFile->store('portfolio', 'public');
        }

        $imageUrl = trim((string) $request->input('image_url'));

        if ($imageUrl !== '') {
            return $imageUrl;
        }

        return $portfolioItem?->image ?? '';
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function saveItem(?PortfolioItem $portfolioItem, array $data): PortfolioItem
    {
        return DB::transaction(function () use ($portfolioItem, $data): PortfolioItem {
            if ($data['is_featured']) {
                $featuredQuery = PortfolioItem::query()->where('is_featured', true);

                if ($portfolioItem) {
                    $featuredQuery->where('id', '!=', $portfolioItem->id);
                }

                $featuredQuery->update(['is_featured' => false]);
            }

            $portfolioItem ??= new PortfolioItem;
            $portfolioItem->fill($data);
            $portfolioItem->save();

            if (! PortfolioItem::query()->where('is_featured', true)->exists()) {
                $portfolioItem->update(['is_featured' => true]);
            }

            return $portfolioItem;
        });
    }

    private function deleteStoredImage(string $image): void
    {
        if ($image !== '' && ! Str::startsWith($image, ['http://', 'https://'])) {
            Storage::disk('public')->delete($image);
        }
    }
}
