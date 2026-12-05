<?php

namespace App\Models;

use App\Policies\BusinessHours\BusinessHourPolicy;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

#[UsePolicy(BusinessHourPolicy::class)]
class BusinessHour extends Model
{
    /** @use HasFactory<BusinessHourFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'day_of_week',
        'opens_at',
        'closes_at',
    ];

    protected $casts = [
        'day_of_week' => 'integer',
        'opens_at' => 'datetime:H:i',
        'closes_at' => 'datetime:H:i',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $businessHour): void {
            if (Auth::id() !== null) {
                $businessHour->created_by ??= Auth::id();
                $businessHour->updated_by ??= Auth::id();
            }
        });

        static::updating(function (self $businessHour): void {
            if (Auth::id() !== null) {
                $businessHour->updated_by = Auth::id();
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
