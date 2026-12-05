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

// payment page and submission
Route::get('/charities/{id}/pay', [ContributorController::class, 'paymentPage'])->name('charities.payment');
Route::post('/charities/{id}/pay', [ContributorController::class, 'processPayment'])->name('charities.pay.store');

// student profile
Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
Route::put('/profile/{id}', [StudentController::class, 'updateProfile'])->name('profile.update');
