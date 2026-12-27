<?php

use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::controller(PublicSiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');

    Route::name('public.')->group(function () {
        Route::get('/about', 'about')->name('about');
        Route::get('/features', 'features')->name('features');
        Route::get('/pricing', 'pricing')->name('pricing');
        Route::get('/faqs', 'faqs')->name('faqs');
        Route::get('/api/public/faqs', 'searchFaqs')->name('faqs.search');
        Route::get('/announcements', 'announcements')->name('announcements');
        Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
        Route::get('/robots.txt', 'robots')->name('robots');
        Route::get('/contact', 'contact')->name('contact');
        Route::post('/contact', 'storeContact')->middleware('throttle:10,1')->name('contact.store');
        Route::get('/legal/{page}', 'legal')
            ->whereIn('page', array_keys(PublicSiteController::LEGAL_PAGES))
            ->name('legal');
    });
});
