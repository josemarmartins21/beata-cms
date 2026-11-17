<?php

namespace App\Models;

use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    use HasUuids;

    protected $fillable = [
        'title',
        'slug',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $page): void {
            if (Auth::id() !== null) {
                $page->created_by ??= Auth::id();
                $page->updated_by ??= Auth::id();
            }
        });

        static::updating(function (self $page): void {
            if (Auth::id() !== null) {
                $page->updated_by = Auth::id();
            }
        });
    }

    protected $casts = [
        'status' => 'boolean',
    ];

    public function sections(): HasMany
    {
        return $this->hasMany(PageSection::class);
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
