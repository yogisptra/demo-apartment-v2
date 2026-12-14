<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/landing', [LandingController::class, 'apiLanding']);
Route::post('/enquiry', [LandingController::class, 'storeEnquiry']);
Route::post('/newsletter', [LandingController::class, 'storeNewsletter']);
