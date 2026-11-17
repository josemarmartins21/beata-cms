<?php

namespace App\Models;

use Database\Factories\WebsiteSettingFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class WebsiteSetting extends Model
{
    /** @use HasFactory<WebsiteSettingFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'name',
        'description',
        'logo_path',
        'phone',
        'email',
        'address',
        'plus_code',
        'latitude',
        'longitude',
        'currency',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_active' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $websiteSetting): void {
            if (Auth::id() !== null) {
                $websiteSetting->created_by ??= Auth::id();
                $websiteSetting->updated_by ??= Auth::id();
            }
        });

        static::updating(function (self $websiteSetting): void {
            if (Auth::id() !== null) {
                $websiteSetting->updated_by = Auth::id();
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
