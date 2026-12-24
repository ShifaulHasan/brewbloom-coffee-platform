<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    /** Config theke 2 ghontar slot-er talika */
    public function slots(): array
    {
        return collect(config('brewbloom.reservation.slots'))->map(fn (array $s) => [
            'start' => $s[0],
            'end' => $s[1],
            'label' => Carbon::createFromFormat('H:i', $s[0])->format('h:i A')
                . ' to ' . Carbon::createFromFormat('H:i', $s[1])->format('h:i A'),
        ])->all();
    }

    public function slotStarts(): array
    {
        return array_column($this->slots(), 'start');
    }

    /** Aj theke ager dinguloy kon kon din bachte parbe */
    public function dates(): array
    {
        return collect(range(0, (int) config('brewbloom.reservation.max_days_ahead')))->map(function (int $i) {
            $date = today()->addDays($i);

            return [
                'value' => $date->toDateString(),
                'label' => match ($i) {
                    0 => 'Today',
                    1 => 'Tomorrow',
                    default => $date->format('D, M j'),
                },
            ];
        })->all();
    }

    public function maxDate(): string
    {
        return today()->addDays((int) config('brewbloom.reservation.max_days_ahead'))->toDateString();
    }

    /** Oi somoy khali ebong guest-der jaiga hobe emon table */
    public function availableTables(string $date, string $start, int $guests): Collection
    {
        $busy = $this->conflicts($date, $start, $this->endFor($start))->pluck('restaurant_table_id');

        return RestaurantTable::where('is_active', true)
            ->where('capacity', '>=', $guests)
            ->whereNotIn('id', $busy)
            ->orderBy('capacity')
            ->orderBy('name')
            ->get();
    }

    public function book(User $user, array $data): Reservation
    {
        $date = $data['date'];
        $start = $data['start'];
        $end = $this->endFor($start);

        return DB::transaction(function () use ($user, $data, $date, $start, $end) {
            // Table-ke tala dei: duijon ekshathe chaple ekjon-i dhukte parbe
            $table = RestaurantTable::whereKey($data['table_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (! $table) {
                throw ValidationException::withMessages(['table_id' => 'That table is not available. Please pick another.']);
            }

            if ($table->capacity < $data['guests']) {
                throw ValidationException::withMessages([
                    'table_id' => "{$table->name} seats {$table->capacity} guests. Pick a bigger table.",
                ]);
            }

            if (Carbon::parse("{$date} {$start}")->isPast()) {
                throw ValidationException::withMessages(['start' => 'That time has already passed. Pick a later slot.']);
            }

            $upcoming = Reservation::where('user_id', $user->id)->active()
                ->whereDate('reservation_date', '>=', today())->count();

            if ($upcoming >= (int) config('brewbloom.reservation.max_active_per_user')) {
                throw ValidationException::withMessages([
                    'table_id' => 'You already have ' . config('brewbloom.reservation.max_active_per_user')
                        . ' upcoming reservations. Cancel one to book another.',
                ]);
            }

            $conflicts = $this->conflicts($date, $start, $end);

            if ($conflicts->contains('user_id', $user->id)) {
                throw ValidationException::withMessages(['start' => 'You already have a booking at this time.']);
            }

            if ($conflicts->contains('restaurant_table_id', $table->id)) {
                throw ValidationException::withMessages([
                    'table_id' => 'Someone just booked this table for that time. Please pick another table or time.',
                ]);
            }

            return Reservation::create([
                'user_id' => $user->id,
                'restaurant_table_id' => $table->id,
                'reservation_date' => $date,
                'start_time' => $start . ':00',
                'end_time' => $end . ':00',
                'guests' => $data['guests'],
                'status' => ReservationStatus::Confirmed,
                'note' => $data['note'] ?? null,
            ]);
        });
    }

    public function cancel(Reservation $reservation): void
    {
        $reservation->update(['status' => ReservationStatus::Cancelled]);
    }

    /**
     * Overlap-er shutro: notun shuru < ager shesh  AND  notun shesh > ager shuru
     */
    private function conflicts(string $date, string $start, string $end): Collection
    {
        return Reservation::active()
            ->whereDate('reservation_date', $date)
            ->where('start_time', '<', $end . ':00')
            ->where('end_time', '>', $start . ':00')
            ->get(['id', 'restaurant_table_id', 'user_id']);
    }

    private function endFor(string $start): string
    {
        foreach ($this->slots() as $slot) {
            if ($slot['start'] === $start) {
                return $slot['end'];
            }
        }

        throw ValidationException::withMessages(['start' => 'Choose one of the listed time slots.']);
    }
}