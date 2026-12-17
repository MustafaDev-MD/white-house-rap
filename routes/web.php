<?php

use App\Http\Middleware\EnsureSiteFeatureIsEnabled;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('about', 'pages.about')->name('about');
Route::view('contact', 'pages.contact')->name('contact');
Route::view('topics', 'pages.topics.index')->name('topics.index');

foreach (['theoretical-metaphysics-research', 'mineral-resources', 'music', 'psychological-wellbeing'] as $slug) {
    Route::view($slug, 'pages.topics.'.$slug, ['topic' => config('topics.'.$slug)])->name('topics.'.$slug);
    Route::permanentRedirect('topics/'.$slug, '/'.$slug);
}

foreach (['notice-board', 'members-chat', 'intellectual-property'] as $slug) {
    Route::view('topics/'.$slug, 'pages.topics.'.$slug, ['topic' => config('topics.'.$slug)])->name('topics.'.$slug);
}

Route::get('sitemap.xml', function (): Response {
    return response()->view('sitemap')->header('Content-Type', 'application/xml; charset=UTF-8');
})->name('sitemap');

Route::view('dashboard', 'dashboard')
    ->middleware([EnsureSiteFeatureIsEnabled::class.':accounts', EnsureSiteFeatureIsEnabled::class.':dashboard', 'auth', 'verified'])
    ->name('dashboard');

Route::prefix('membership')->middleware([EnsureSiteFeatureIsEnabled::class.':accounts', EnsureSiteFeatureIsEnabled::class.':membership'])->group(function (): void {
    Route::view('/', 'pages.membership.index')->name('membership');

    Route::middleware(['auth', 'verified'])->group(function (): void {
        Route::view('checkout', 'pages.membership.checkout')->name('membership.checkout');
        Route::view('nda', 'pages.membership.nda')->name('membership.nda');
    });
});

require __DIR__.'/settings.php';
