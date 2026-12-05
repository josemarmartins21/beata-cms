<?php

namespace App\Providers;

use App\Models\User;
use App\Services\BusinessHours\BusinessHourService;
use App\Services\BusinessHours\Contracts\BusinessHourInterface;
use App\Services\Pages\Contracts\PageInterface;
use App\Services\Pages\PageService;
use App\Services\Permissions\Contracts\RolePermissionInterface;
use App\Services\Permissions\RolePermissionService;
use App\Services\SocialLinks\Contracts\SocialLinkInterface;
use App\Services\SocialLinks\SocialLinkService;
use App\Services\Users\Contracts\UserInterface;
use App\Services\Users\UserService;
use App\Services\WebsiteSettings\Contracts\WebsiteSettingInterface;
use App\Services\WebsiteSettings\WebsiteSettingService;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PageInterface::class, PageService::class);
        $this->app->bind(BusinessHourInterface::class, BusinessHourService::class);
        $this->app->bind(SocialLinkInterface::class, SocialLinkService::class);
        $this->app->bind(WebsiteSettingInterface::class, WebsiteSettingService::class);
        $this->app->bind(RolePermissionInterface::class, RolePermissionService::class);
        $this->app->bind(UserInterface::class, UserService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });

        Gate::before(function ($user) {
            return $user->hasRole('Super Administrador') ? true : null;
        });

        Gate::define('admin', function (User $user) {
            return $user->hasRole('Administrador');
        });

    }
}
