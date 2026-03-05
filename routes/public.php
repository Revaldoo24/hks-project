<?php

use App\Http\Controllers\Public\ArticleController;
use App\Http\Controllers\Public\CareerController;
use App\Http\Controllers\Public\DealerInquiryController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\LegalController;
use App\Http\Controllers\Public\ProductRegistrationController;
use App\Http\Controllers\Public\SubholdingController;
use App\Http\Controllers\Public\SubholdingProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/id');

Route::prefix('{locale}')
    ->middleware('set.locale')
    ->group(function (): void {
        Route::get('/', [HomeController::class, 'index'])->name('public.home');
        Route::get('/subholdings/{subholding:slug}', [SubholdingController::class, 'show'])->name('public.subholdings.show');
        Route::get('/subholdings/{subholding:slug}/products/{product:slug}', [SubholdingProductController::class, 'show'])
            ->name('public.subholdings.products.show');
        Route::post('/subholdings/{subholding:slug}/product-registrations', [ProductRegistrationController::class, 'store'])
            ->middleware(['honeypot', 'throttle:5,1'])
            ->name('public.subholdings.registrations.store');
        Route::post('/subholdings/{subholding:slug}/dealer-inquiries', [DealerInquiryController::class, 'store'])
            ->middleware(['honeypot', 'throttle:5,1'])
            ->name('public.subholdings.dealers.store');

        Route::get('/articles', [ArticleController::class, 'index'])->name('public.articles.index');
        Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('public.articles.show');

        Route::get('/careers', [CareerController::class, 'index'])->name('public.careers.index');
        Route::get('/careers/{job:slug}', [CareerController::class, 'show'])->name('public.careers.show');
        Route::post('/careers/{job:slug}/apply', [CareerController::class, 'apply'])
            ->middleware(['honeypot', 'throttle:5,1'])
            ->name('public.careers.apply');

        Route::get('/legal/privacy-policy', [LegalController::class, 'privacy'])->name('public.legal.privacy');
        Route::get('/legal/terms-conditions', [LegalController::class, 'terms'])->name('public.legal.terms');
        Route::get('/legal/sitemap', [LegalController::class, 'sitemap'])->name('public.legal.sitemap');
    });
