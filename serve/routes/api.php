<?php

use App\Http\Controllers\BusinessHourController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PageSectionController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\PublicSocialLinkController;
use App\Http\Controllers\PublicWebsiteSettingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SocialLinkController;
use App\Http\Controllers\TogglePageSectionStatusController;
use App\Http\Controllers\TogglePageStatusController;
use App\Http\Controllers\ToggleSocialLinkStatusController;
use App\Http\Controllers\ToggleUserStatusController;
use App\Http\Controllers\ToggleWebsiteSettingStatusController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\WebsiteSettingController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware('auth:sanctum')->group(function () {

    Route::resource('users', UserController::class)->except(['edit', 'create']);
    Route::patch('users/{user}/toggle', ToggleUserStatusController::class);

    Route::resource('social-links', SocialLinkController::class)->except(['create', 'edit']);
    Route::patch('social-links/{socialLink}/toggle', ToggleSocialLinkStatusController::class);

    Route::resource('pages', PageController::class)->only(['index', 'show', 'update']);
    Route::patch('pages/{page}/toggle', TogglePageStatusController::class);

    Route::get('pages/{page}/sections', [PageSectionController::class, 'index']);
    Route::get('pages/{page}/sections/{section}', [PageSectionController::class, 'show']);
    Route::put('pages/{page}/sections/{section}', [PageSectionController::class, 'update']);
    Route::patch('pages/{page}/sections/reorder', [PageSectionController::class, 'reorder']);
    Route::patch('pages/{page}/sections/{section}/toggle', TogglePageSectionStatusController::class);

    Route::resource('website-settings', WebsiteSettingController::class);
    Route::patch('website-settings/{websiteSetting}/toggle', ToggleWebsiteSettingStatusController::class);

    Route::resource('business-hours', BusinessHourController::class)->except(['show', 'create', 'edit']);

    Route::middleware('can:admin')->group(function () {
        Route::get('roles', [RoleController::class, 'index']);
        Route::get('roles/{role}', [RoleController::class, 'show']);
        Route::get('permissions', [PermissionController::class, 'index']);

        Route::put('users/{user}/roles/administrator', [RoleController::class, 'promote']);
        Route::put('users/{user}/roles/{role}', [RoleController::class, 'assign']);
        Route::delete('users/{user}/roles/{role}', [RoleController::class, 'remove']);

        Route::put('users/{user}/permissions/{permission}', [PermissionController::class, 'assignDirect']);
        Route::delete('users/{user}/permissions/{permission}', [PermissionController::class, 'removeDirect']);

        Route::put('roles/{role}/permissions/{permission}', [RoleController::class, 'assignPermission']);
        Route::delete('roles/{role}/permissions/{permission}', [RoleController::class, 'removePermission']);

        Route::get('users/{user}/permissions', [PermissionController::class, 'effective']);
    });
});

Route::prefix('public')->group(function () {
    Route::get('pages', [PublicPageController::class, 'index']);
    Route::get('pages/{slug}', [PublicPageController::class, 'show']);
    Route::get('website-settings', PublicWebsiteSettingController::class);
    Route::get('social-links', PublicSocialLinkController::class);

    Route::get('users', function () {
        return User::with('roles', 'permissions')->get();
    });
});
