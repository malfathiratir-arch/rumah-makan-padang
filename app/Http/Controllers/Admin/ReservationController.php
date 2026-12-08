<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $dateFilter = $request->input('date', '');

        $reservationsQuery = Reservation::query()
            ->with('table')
            ->orderByDesc('reservation_date')
            ->orderBy('time_slot');

        if ($dateFilter !== '') {
            $reservationsQuery->whereDate('reservation_date', $dateFilter);
        }

        if ($request->filled('status') && array_key_exists($request->input('status'), Reservation::STATUSES)) {
            $reservationsQuery->where('status', $request->input('status'));
        }

        $tables = DiningTable::query()
            ->withCount(['reservations as upcoming_reservations_count' => function ($q): void {
                $q->occupying()->whereDate('reservation_date', '>=', now()->toDateString());
            }])
            ->orderBy('code')
            ->get();

        return view('admin.reservations.index', [
            'reservations' => $reservationsQuery->paginate(15)->withQueryString(),
            'tables' => $tables,
            'dateFilter' => $dateFilter,
        ]);
    }

    public function updateStatus(Request $request, Reservation $reservation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Reservation::STATUSES))],
        ]);

        $reservation->update(['status' => $validated['status']]);

        return back()->with('status', sprintf(
            'Status reservasi %s diperbarui menjadi %s.',
            $reservation->booking_code,
            $reservation->status_label
        ));
    }
}
