<?php

use App\Http\Controllers\Admin\ApplicantController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CtaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SubholdingController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('admin', static function () {
    return auth()->check()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('login');
});

Route::prefix('admin')
    ->middleware('auth')
    ->as('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('banners', BannerController::class);
        Route::resource('ctas', CtaController::class);
        Route::resource('articles', ArticleController::class);
        Route::resource('subholdings', SubholdingController::class);
        Route::resource('subholdings.products', ProductController::class)->except(['show']);
        Route::resource('jobs', JobController::class);

        Route::get('applicants', [ApplicantController::class, 'index'])->name('applicants.index');
        Route::get('applicants/export', [ApplicantController::class, 'export'])->name('applicants.export');
        Route::get('applicants/{applicant}', [ApplicantController::class, 'show'])->name('applicants.show');
        Route::get('applicants/{applicant}/cv', [ApplicantController::class, 'downloadCv'])->name('applicants.cv');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
