<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InsightsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\InsightController as AdminInsightController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});


Route::get('/benefits', function () {
    return view('benefits');
});

Route::get('/quote', function () {
    return view('quote');
});
Route::post('/quote', [App\Http\Controllers\QuoteController::class, 'store']);

Route::get('/track', function () {
    return view('track');
});

Route::get('/interest', function () {
    return view('interest');
});
Route::post('/interest', [App\Http\Controllers\InterestController::class, 'store']);

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
});

Route::get('/terms-and-conditions', function () {
    return view('terms-and-conditions');
});


Route::get('/contact', function () {
    return view('contact');
});

Route::get('/insights', [InsightsController::class, 'index']);
Route::get('/insights/{slug}', [InsightsController::class, 'show']);

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('insights', AdminInsightController::class);
    Route::resource('interests', App\Http\Controllers\Admin\InterestController::class)->only(['index', 'destroy']);
    Route::resource('quotes', App\Http\Controllers\Admin\QuoteController::class)->only(['index', 'show', 'destroy']);
});
