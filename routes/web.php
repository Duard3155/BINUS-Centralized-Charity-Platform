<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CharityController;
use App\Http\Controllers\ContributorController;
use App\Http\Controllers\OrginaztionController;
use App\Http\Controllers\StudentController;


// dashboard
Route::get('/', [CharityController::class, 'dashboard'])->name('dashboard');

// charty details
Route::get('/charities/{id}', [CharityController::class, 'details'])->name('charities.details');

// Payment page & submission
Route::get('/charities/{id}/pay', [ContributorController::class, 'paymentPage'])->name('charities.payment');
Route::post('/charities/{id}/pay', [ContributorController::class, 'processPayment'])->name('charities.pay.store');

// Payment receipt / success page
Route::get('/contributions/{id}/receipt', [ContributorController::class, 'receipt'])->name('contributions.receipt');

// Student profile
Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
Route::put('/profile/{id}', [StudentController::class, 'updateProfile'])->name('profile.update');

// For language
Route::post('/language/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'id'], true)) {
        abort(404);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('language.switch');

