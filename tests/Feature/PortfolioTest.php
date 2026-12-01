<?php

use App\Services\PortfolioService;

test('the portfolio home page renders successfully', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertViewIs('pages.home')
        ->assertViewHasAll(['featured', 'columnA', 'columnB']);
});

test('the founders about page renders successfully', function () {
    $response = $this->get(route('founders'));

    $response->assertOk()
        ->assertViewIs('pages.about')
        ->assertViewHas('founders');
});

test('portfolio service rejects items reusing the featured hero image', function () {
    $service = app(PortfolioService::class);
    $featured = ['image' => 'https://example.com/hero.jpg'];
    $columnA = [[
        'id' => 1,
        'title' => 'Duplicate Hero',
        'location' => 'Paris',
        'year' => '2026',
        'column' => 'a',
        'image' => 'https://example.com/hero.jpg',
    ]];

    expect(fn () => $service->validatePortfolioData($featured, $columnA, []))
        ->toThrow(InvalidArgumentException::class);
});
