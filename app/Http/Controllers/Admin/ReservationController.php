<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        // eager loading: customer ar table ek query-te
        $reservations = Reservation::active()
            ->with(['user:id,name,phone,email', 'table:id,name,capacity'])
            ->whereDate('reservation_date', '>=', today())
            ->orderBy('reservation_date')->orderBy('start_time')
            ->get()
            ->groupBy(fn (Reservation $r) => $r->reservation_date->toDateString());

        return view('admin.reservations.index', ['days' => $reservations]);
    }

    public function cancel(Reservation $reservation, ReservationService $service): RedirectResponse
    {
        $service->cancel($reservation);

        return back()->with('status', "The booking for {$reservation->user->name} was cancelled.");
    }
}