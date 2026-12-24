<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReservationRequest;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerReservationController extends Controller
{
    public function __construct(private readonly ReservationService $reservations)
    {
    }

    public function create(): View
    {
        abort_if(auth()->user()->isAdmin(), 403);

        return view('reservations.create', [
            'config' => [
                'dates' => $this->reservations->dates(),
                'slots' => $this->reservations->slots(),
                'today' => today()->toDateString(),
                'nowTime' => now()->format('H:i'),
                'maxGuests' => (int) (RestaurantTable::where('is_active', true)->max('capacity') ?: 2),
                'url' => route('reservations.availability'),
                'old' => old(),
            ],
        ]);
    }

    // Form-er "kon table khali" JSON
    public function availability(Request $request): JsonResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start' => ['required', 'date_format:H:i', Rule::in($this->reservations->slotStarts())],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $tables = $this->reservations
            ->availableTables($data['date'], $data['start'], (int) $data['guests'])
            ->map(fn (RestaurantTable $t) => ['id' => $t->id, 'name' => $t->name, 'capacity' => $t->capacity])
            ->values();

        return response()->json(['tables' => $tables]);
    }

    public function store(ReservationRequest $request): RedirectResponse
    {
        $reservation = $this->reservations->book($request->user(), $request->validated())->load('table');

        return redirect()->to(route('account.show') . '#reservations')
            ->with('status', "{$reservation->table->name} is reserved on "
                . $reservation->reservation_date->format('D, M j') . ', ' . $reservation->timeRange() . '.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        Gate::authorize('cancel', $reservation);

        if (! $reservation->canBeCancelled()) {
            return back()->with('error', 'This booking can no longer be cancelled.');
        }

        $this->reservations->cancel($reservation);

        return back()->with('status', 'Your reservation was cancelled.');
    }
}