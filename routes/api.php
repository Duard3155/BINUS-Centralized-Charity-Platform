<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\CharityController;
use App\Http\Controllers\ContributorController;

Route::apiResource('students', StudentController::class);
Route::apiResource('organizations', OrganizationController::class);
Route::apiResource('charities', CharityController::class);
Route::apiResource('contributors', ContributorController::class);