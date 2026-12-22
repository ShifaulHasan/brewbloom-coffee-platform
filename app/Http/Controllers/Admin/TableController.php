<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TableRequest;
use App\Models\RestaurantTable;
use App\Services\TableAvailabilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TableController extends Controller
{
    public function index(TableAvailabilityService $availability): View
    {
        return view('admin.tables.index', [
            'tables' => RestaurantTable::withCount('reservations')->orderBy('capacity')->orderBy('name')->get(),
            
            'live' => collect($availability->snapshot()['tables'])->keyBy('id'),
        ]);
    }

    public function store(TableRequest $request): RedirectResponse
    {
        $table = RestaurantTable::create($request->tableData());

        return redirect()->route('admin.tables.index')
            ->with('status', "{$table->name} was added. It shows on the live tables board.");
    }

    public function edit(RestaurantTable $table): View
    {
        return view('admin.tables.edit', ['table' => $table]);
    }

    public function update(TableRequest $request, RestaurantTable $table): RedirectResponse
    {
        $table->update($request->tableData());

        return redirect()->route('admin.tables.index')
            ->with('status', "{$table->name} was updated.");
    }

    public function destroy(RestaurantTable $table): RedirectResponse
    {
       
        $hasUpcoming = $table->reservations()
            ->whereDate('reservation_date', '>=', today())
            ->whereIn('status', [ReservationStatus::Pending->value, ReservationStatus::Confirmed->value])
            ->exists();

        if ($hasUpcoming) {
            return back()->withErrors([
                'category' => "{$table->name} has upcoming reservations. Hide it instead, or cancel the bookings first.",
            ]);
        }

        $table->delete();

        return redirect()->route('admin.tables.index')->with('status', 'Table deleted.');
    }
}