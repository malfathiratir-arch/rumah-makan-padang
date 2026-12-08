<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Reservation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $ordersTodayCount = Order::query()->whereDate('created_at', $today)->count();
        $newOrdersCount = Order::query()->where('status', Order::STATUS_NEW)->count();

        $revenueToday = (int) Order::query()
            ->whereDate('created_at', $today)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_amount');

        $totalRevenue = (int) Order::query()
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_amount');

        $reservationsTodayCount = Reservation::query()
            ->whereDate('reservation_date', $today)
            ->where('status', '!=', Reservation::STATUS_CANCELLED)
            ->count();

        $activeTablesCount = DiningTable::query()->active()->count();
        $totalTablesCount = DiningTable::query()->count();
        $availableMenuCount = MenuItem::query()->available()->count();

        $recentOrders = Order::query()
            ->with('items')
            ->latest()
            ->take(6)
            ->get();

        $todayReservations = Reservation::query()
            ->with('table')
            ->whereDate('reservation_date', $today)
            ->orderBy('time_slot')
            ->get();

        return view('admin.dashboard', [
            'ordersTodayCount' => $ordersTodayCount,
            'newOrdersCount' => $newOrdersCount,
            'revenueToday' => $revenueToday,
            'totalRevenue' => $totalRevenue,
            'reservationsTodayCount' => $reservationsTodayCount,
            'activeTablesCount' => $activeTablesCount,
            'totalTablesCount' => $totalTablesCount,
            'availableMenuCount' => $availableMenuCount,
            'recentOrders' => $recentOrders,
            'todayReservations' => $todayReservations,
        ]);
    }
}
