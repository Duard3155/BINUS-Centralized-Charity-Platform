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