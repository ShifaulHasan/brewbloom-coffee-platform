<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use Illuminate\Support\Carbon;

class TableAvailabilityService
{
    public function snapshot(?Carbon $at = null): array
    {
        $at ??= now();

        $tables = RestaurantTable::where('is_active', true)
            ->orderBy('capacity')->orderBy('name')->get();

        $busyIds = Reservation::whereDate('reservation_date', $at->toDateString())
            ->whereIn('status', [ReservationStatus::Pending->value, ReservationStatus::Confirmed->value])
            ->where('start_time', '<=', $at->format('H:i:s'))
            ->where('end_time', '>', $at->format('H:i:s'))
            ->pluck('restaurant_table_id')
            ->all();

        $rows = $tables->map(fn (RestaurantTable $t) => [
            'id' => $t->id,
            'name' => $t->name,
            'capacity' => $t->capacity,
            'is_free' => ! in_array($t->id, $busyIds, true),
        ])->values();

        return [
            'updated_at' => $at->format('h:i A'),
            'total' => $rows->count(),
            'free' => $rows->where('is_free', true)->count(),
            'tables' => $rows->all(),
        ];
    }
}