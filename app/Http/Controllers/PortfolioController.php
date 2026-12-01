<?php

namespace App\Http\Controllers;

use App\Services\PortfolioService;
use Illuminate\Contracts\View\View;

class PortfolioController extends Controller
{
    public function __construct(
        private readonly PortfolioService $portfolioService,
    ) {}

    /**
     * Display the main portfolio home page (GET /).
     */
    public function index(): View
    {
        $featured = $this->portfolioService->getFeatured();
        $columns = $this->portfolioService->getColumns();

        return view('pages.home', [
            'featured' => $featured,
            'columnA' => $columns['columnA'],
            'columnB' => $columns['columnB'],
        ]);
    }

    /**
     * Display the studio founders/about page (GET /about).
     */
    public function about(): View
    {
        $founders = $this->portfolioService->getFounders();

        return view('pages.about', compact('founders'));
    }
}
