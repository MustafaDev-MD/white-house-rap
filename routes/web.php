<?php

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::prefix('topics')->name('topics.')->group(function (): void {
    Route::view('/', 'pages.topics.index')->name('index');

    $topicViews = [
        'theoretical-metaphysics-research' => 'pages.topics.theoretical-metaphysics-research',
        'music' => 'pages.topics.music',
        'psychological-wellbeing' => 'pages.topics.psychological-wellbeing',
        'mineral-resources' => 'pages.topics.mineral-resources',
        'notice-board' => 'pages.topics.notice-board',
        'members-chat' => 'pages.topics.members-chat',
        'intellectual-property' => 'pages.topics.intellectual-property',
    ];

    foreach ($topicViews as $slug => $view) {
        Route::view($slug, $view, ['topic' => config('topics.'.$slug)])->name($slug);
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
