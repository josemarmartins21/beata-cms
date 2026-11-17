<?php

namespace App\Models;

use Database\Factories\SocialLinkFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class SocialLink extends Model
{
    /** @use HasFactory<SocialLinkFactory> */
    use HasFactory;

    use HasUuids;

    protected $fillable = [
        'platform',
        'url',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $socialLink): void {
            if (Auth::id() !== null) {
                $socialLink->created_by ??= Auth::id();
                $socialLink->updated_by ??= Auth::id();
            }
        });

        static::updating(function (self $socialLink): void {
            if (Auth::id() !== null) {
                $socialLink->updated_by = Auth::id();
            }
        });
    }

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
