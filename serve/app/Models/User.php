<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, HasUuids, Notifiable;

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::deleting(function (User $user) {});
    }

    public function createdPages(): HasMany
    {
        return $this->hasMany(Page::class, 'created_by');
    }

    public function updatedPages(): HasMany
    {
        return $this->hasMany(Page::class, 'updated_by');
    }

    public function createdSocialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class, 'created_by');
    }

    public function updatedSocialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class, 'updated_by');
    }

    public function createdBusinessHours(): HasMany
    {
        return $this->hasMany(BusinessHour::class, 'created_by');
    }

    public function updatedBusinessHours(): HasMany
    {
        return $this->hasMany(BusinessHour::class, 'updated_by');
    }

    public function createdWebsiteSettings(): HasMany
    {
        return $this->hasMany(WebsiteSetting::class, 'created_by');
    }

    public function updatedWebsiteSettings(): HasMany
    {
        return $this->hasMany(WebsiteSetting::class, 'updated_by');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'status' => 'boolean',
        ];
    }
}
