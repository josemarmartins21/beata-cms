<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class PageSection extends Model
{
    use HasFactory;
    use HasUuids;

    protected $fillable = [
        'key',
        'title',
        'content',
        'is_visible',
        'position',
    ];

    protected $casts = [
        'content' => 'array',
        'is_visible' => 'boolean',
        'position' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $section): void {
            if (Auth::id() !== null) {
                $section->created_by ??= Auth::id();
                $section->updated_by ??= Auth::id();
            }
        });

        static::updating(function (self $section): void {
            if (Auth::id() !== null) {
                $section->updated_by = Auth::id();
            }
        });
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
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
