<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\PhishingController;

Route::get('/login', function () {
    return redirect('/facebook-login');
})->name('login');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('campaigns', CampaignController::class);

Route::get('/facebook-login', [PhishingController::class, 'showLoginPage'])
    ->name('phishing.login');

Route::post('/facebook-login', [PhishingController::class, 'captureCredentials'])
    ->name('phishing.capture');