<?php

use App\Http\Controllers\BusinessHourController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PublicSocialLinkController;
use App\Http\Controllers\PublicWebsiteSettingController;
use App\Http\Controllers\SocialLinkController;
use App\Http\Controllers\ToggleSocialLinkStatusController;
use App\Http\Controllers\ToggleWebsiteSettingStatusController;
use App\Http\Controllers\WebsiteSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::apiResource('social-links', SocialLinkController::class);
    Route::patch('social-links/{socialLink}/toggle', [ToggleSocialLinkStatusController::class, 'toggle']);
    Route::resource('pages', PageController::class);
    
    Route::resource('website-settings', WebsiteSettingController::class);
    Route::patch('website-settings/{websiteSetting}/activate', [ToggleWebsiteSettingStatusController::class, 'active']);

    Route::resource('business-hours', BusinessHourController::class)->except(['show', 'create', 'edit']);
});

Route::prefix('public')->group(function () {
    Route::get('website-settings', PublicWebsiteSettingController::class);
    Route::get('social-links', PublicSocialLinkController::class);
});
