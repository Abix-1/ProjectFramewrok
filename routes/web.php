<?php

// Import Laravel's Route facade to register HTTP request endpoints
use Illuminate\Support\Facades\Route;

// Import the controller responsible for retrieving portfolio data and rendering pages
use App\Http\Controllers\PortfolioController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| These routes handle public web traffic. Each route maps an incoming HTTP 
| GET request to a specific method inside PortfolioController.
|
*/

// GET / -> Calls the 'index' method on PortfolioController.
// ->name('home') provides a named reference so Blade templates can write route('home').
Route::get('/', [PortfolioController::class, 'index'])->name('home');

// GET /about -> Calls the 'about' method on PortfolioController.
// ->name('founders') provides a named reference for the studio about/founders page.
Route::get('/about', [PortfolioController::class, 'about'])->name('founders');