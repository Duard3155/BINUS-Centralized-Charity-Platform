<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CharityController;
use App\Http\Controllers\ContributorController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;



// dashboard
Route::get('/', [CharityController::class, 'dashboard'])->name('dashboard');

// charty details
Route::get('/charities/{id}', [CharityController::class, 'details'])->name('charities.details');

// Student-only payment routes
Route::middleware('auth:student')->group(function () {

    Route::get('/charities/{id}/pay', [ContributorController::class, 'paymentPage'])
        ->name('charities.payment');

    Route::post('/charities/{id}/pay', [ContributorController::class, 'processPayment'])
        ->name('charities.pay.store');

    // Payment receipt / success page
    Route::get('/contributions/{id}/receipt', [ContributorController::class, 'receipt'])->name('contributions.receipt');
});



// Student-only routes
Route::middleware('auth:student')->group(function () {

    Route::get('/profile', [StudentController::class, 'profile'])
        ->name('profile');

    Route::put('/profile/{id}', [StudentController::class, 'updateProfile'])
        ->name('profile.update');

});

// Admin-only routes
Route::middleware('auth:admin')->group(function () {

    Route::get('/admin', function () {
        return view('AdminDashboard');
    })->name('admin.dashboard');

});

// For language
Route::post('/language/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'id'], true)) {
        abort(404);
    }

    session(['locale' => $locale]);

    return redirect()->back();
})->name('language.switch');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// Student registration
Route::middleware('guest:student,admin')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});


// for admikn crud
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    // Charity CRUD
    Route::get('/charities', [AdminController::class, 'charities'])
        ->name('charities.index');

    Route::get('/charities/create', [AdminController::class, 'createCharity'])
        ->name('charities.create');

    Route::post('/charities', [AdminController::class, 'storeCharity'])
        ->name('charities.store');

    Route::get('/charities/{id}/edit', [AdminController::class, 'editCharity'])
        ->name('charities.edit');

    Route::put('/charities/{id}', [AdminController::class, 'updateCharity'])
        ->name('charities.update');

    Route::delete('/charities/{id}', [AdminController::class, 'destroyCharity'])
        ->name('charities.destroy');


    // Organization CRUD
    Route::get('/organizations', [AdminController::class, 'organizations'])
        ->name('organizations.index');

    Route::get('/organizations/create', [AdminController::class, 'createOrganization'])
        ->name('organizations.create');

    Route::post('/organizations', [AdminController::class, 'storeOrganization'])
        ->name('organizations.store');

    Route::get('/organizations/{id}/edit', [AdminController::class, 'editOrganization'])
        ->name('organizations.edit');

    Route::put('/organizations/{id}', [AdminController::class, 'updateOrganization'])
        ->name('organizations.update');

    Route::delete('/organizations/{id}', [AdminController::class, 'destroyOrganization'])
        ->name('organizations.destroy');
});
