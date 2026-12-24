<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'user_id', 'restaurant_table_id', 'reservation_date',
        'start_time', 'end_time', 'guests', 'status', 'note',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'status' => ReservationStatus::class,
        ];
    }

    // Chalu booking (batil ba sesh noy)
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [
            ReservationStatus::Pending->value,
            ReservationStatus::Confirmed->value,
        ]);
    }

    public function startsAt(): Carbon
    {
        return Carbon::parse($this->reservation_date->toDateString() . ' ' . $this->start_time);
    }

    // Shuru hoyni ebong chalu thakle-i batil kora jay
    public function canBeCancelled(): bool
    {
        return in_array($this->status, [ReservationStatus::Pending, ReservationStatus::Confirmed], true)
            && $this->startsAt()->isFuture();
    }

    public function timeRange(): string
    {
        return Carbon::createFromTimeString($this->start_time)->format('h:i A')
            . ' to '
            . Carbon::createFromTimeString($this->end_time)->format('h:i A');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(RestaurantTable::class, 'restaurant_table_id');
    }
}