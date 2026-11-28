<?php

use App\Http\Controllers\BusinessHourController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PageSectionController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\PublicSocialLinkController;
use App\Http\Controllers\PublicWebsiteSettingController;
use App\Http\Controllers\SocialLinkController;
use App\Http\Controllers\TogglePageSectionStatusController;
use App\Http\Controllers\TogglePageStatusController;
use App\Http\Controllers\ToggleSocialLinkStatusController;
use App\Http\Controllers\ToggleWebsiteSettingStatusController;
use App\Http\Controllers\WebsiteSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware('auth:sanctum')->group(function () {
    Route::resource('social-links', SocialLinkController::class);
    Route::patch('social-links/{socialLink}/toggle', ToggleSocialLinkStatusController::class);

    Route::resource('pages', PageController::class)->only(['index', 'show', 'update']);
    Route::patch('pages/{page}/toggle', TogglePageStatusController::class); 

    Route::get('pages/{page}/sections', [PageSectionController::class, 'index']);
    Route::get('pages/{page}/sections/{section}', [PageSectionController::class, 'show']);
    Route::put('pages/{page}/sections/{section}', [PageSectionController::class, 'update']);
    
    Route::patch('pages/{page}/sections/reorder', [PageSectionController::class , 'reorder'] );
    Route::patch('pages/{page}/sections/{section}/toggle', TogglePageSectionStatusController::class );

    Route::resource('website-settings', WebsiteSettingController::class);
    Route::patch('website-settings/{websiteSetting}/toggle', ToggleWebsiteSettingStatusController::class);

    Route::resource('business-hours', BusinessHourController::class)->except(['show', 'create', 'edit']);
});

Route::prefix('public')->group(function () {
    Route::get('pages', [PublicPageController::class, 'index']);
    Route::get('pages/{slug}', [PublicPageController::class, 'show']);
    Route::get('website-settings', PublicWebsiteSettingController::class);
    Route::get('social-links', PublicSocialLinkController::class);
});
