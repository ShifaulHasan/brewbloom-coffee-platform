<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function show(): View
    {
        $user = auth()->user();

        // Admin-er order, point ba booking nei, tai oi query-gulo chalai na
        if ($user->isAdmin()) {
            return view('account.show', [
                'user' => $user,
                'transactions' => collect(),
                'upcoming' => collect(),
                'past' => collect(),
                'orders' => collect(),
            ]);
        }

        $upcoming = $user->reservations()->active()
            ->with('table:id,name,capacity')
            ->whereDate('reservation_date', '>=', today())
            ->orderBy('reservation_date')->orderBy('start_time')
            ->get();

        return view('account.show', [
            'user' => $user,
            'transactions' => $user->loyaltyTransactions()->with('order:id,order_number')->latest()->limit(10)->get(),
            'upcoming' => $upcoming,
            'past' => $user->reservations()
                ->with('table:id,name')
                ->whereNotIn('id', $upcoming->pluck('id'))
                ->latest('reservation_date')->limit(5)->get(),
            'orders' => $user->orders()->withSum('items', 'quantity')->latest()->limit(5)->get(),
        ]);
    }

    public function update(ProfileRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return redirect()->route('account.show')->with('status', 'Your details were saved.');
    }
}