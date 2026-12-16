<?php

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::prefix('topics')->name('topics.')->group(function (): void {
    foreach (config('topics') as $slug => $topic) {
        Route::view($slug, 'pages.topics.'.$slug, ['topic' => $topic])->name($slug);
    }
});

Route::view('membership', 'pages.membership.index')->name('membership');

Route::get('sitemap.xml', function (): Response {
    return response()->view('sitemap')->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('membership/checkout', 'pages.membership.checkout')->name('membership.checkout');
    Route::view('membership/nda', 'pages.membership.nda')->name('membership.nda');
});

require __DIR__.'/settings.php';
