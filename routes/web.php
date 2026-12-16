<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalPageController;
use App\Http\Controllers\PrintController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Public sections — full pages land in a later slice; the routes exist now so
// navigation and the footer resolve.
Route::view('/fashion', 'placeholder', ['heading' => 'Fashion'])->name('fashion');
Route::get('/print', PrintController::class)->name('print');
Route::view('/submit', 'submit')->name('submit');
Route::view('/partnerships', 'placeholder', ['heading' => 'Partnerships'])->name('partnerships');

Route::get('/privacy-policy', LegalPageController::class)->defaults('slug', 'privacy-policy')->name('legal.privacy');
Route::get('/cookie-policy', LegalPageController::class)->defaults('slug', 'cookie-policy')->name('legal.cookies');
Route::get('/terms', LegalPageController::class)->defaults('slug', 'terms')->name('legal.terms');
Route::view('/faq', 'placeholder', ['heading' => 'FAQ'])->name('faq');

Route::post('/newsletter', function () {
    // Wired to the NewsletterSubscriber boundary in a later slice.
    return back()->with('newsletter_status', 'Thanks — we will be in touch.');
})->middleware('throttle:6,1')->name('newsletter.store');

Route::get('/robots.txt', function () {
    $body = config('seo.allow_indexing')
        ? "User-agent: *\nDisallow:\n"
        : "User-agent: *\nDisallow: /\n";

    return response($body, 200, ['Content-Type' => 'text/plain']);
})->name('robots');
