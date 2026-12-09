<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = now();
        $today = $now->toDateString();
        $yesterday = $now->copy()->subDay()->toDateString();

        $ordersTodayCount = Order::query()->whereDate('created_at', $today)->count();
        $newOrdersCount = Order::query()->where('status', Order::STATUS_NEW)->count();
        $processingOrdersCount = Order::query()->where('status', Order::STATUS_PROCESSING)->count();
        $readyOrdersCount = Order::query()->where('status', Order::STATUS_READY)->count();
        $completedOrdersCount = Order::query()->where('status', Order::STATUS_COMPLETED)->count();

        $revenueToday = (int) Order::query()
            ->whereDate('created_at', $today)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_amount');

        $revenueYesterday = (int) Order::query()
            ->whereDate('created_at', $yesterday)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_amount');

        $revenueGrowthPct = $revenueYesterday > 0
            ? (int) round((($revenueToday - $revenueYesterday) / $revenueYesterday) * 100)
            : null;

        $nonCancelledOrdersCount = Order::query()
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->count();

        $totalRevenue = (int) Order::query()
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_amount');

        $averageOrderValue = $nonCancelledOrdersCount > 0
            ? (int) round($totalRevenue / $nonCancelledOrdersCount)
            : 0;

        $reservationsTodayCount = Reservation::query()
            ->whereDate('reservation_date', $today)
            ->where('status', '!=', Reservation::STATUS_CANCELLED)
            ->count();

        $activeTables = DiningTable::query()->active()->orderBy('code')->get();
        $activeTablesCount = $activeTables->count();
        $totalTablesCount = DiningTable::query()->count();
        $totalSeatsCount = (int) $activeTables->sum('capacity');

        $availableMenuCount = MenuItem::query()->available()->count();
        $totalMenuCount = MenuItem::query()->count();
        $customersCount = User::query()->where('is_admin', false)->count();

        // Grafik Pendapatan 7 Hari Terakhir (agregasi aman di PHP agar kompatibel SQLite/MySQL/PostgreSQL)
        $startDate = $now->copy()->subDays(6)->startOfDay();
        $weekOrders = Order::query()
            ->where('created_at', '>=', $startDate)
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->get(['created_at', 'total_amount']);

        $byDate = [];
        foreach ($weekOrders as $ord) {
            $d = Carbon::parse($ord->created_at)->toDateString();
            $byDate[$d]['revenue'] = ($byDate[$d]['revenue'] ?? 0) + (int) $ord->total_amount;
            $byDate[$d]['orders'] = ($byDate[$d]['orders'] ?? 0) + 1;
        }

        $maxDailyRevenue = max(1, (int) collect($byDate)->max('revenue'));
        $sevenDayChart = [];
        $sevenDayRevenue = 0;

        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $key = $day->toDateString();
            $rev = (int) ($byDate[$key]['revenue'] ?? 0);
            $ordCount = (int) ($byDate[$key]['orders'] ?? 0);
            $sevenDayRevenue += $rev;

            $sevenDayChart[] = [
                'day_label' => $day->locale('id')->translatedFormat('D'),
                'date_short' => $day->locale('id')->translatedFormat('d M'),
                'revenue' => $rev,
                'formatted_revenue' => 'Rp'.number_format($rev, 0, ',', '.'),
                'orders' => $ordCount,
                'height_pct' => $rev > 0 ? max(12, (int) round(($rev / $maxDailyRevenue) * 100)) : 4,
                'is_today' => $key === $today,
            ];
        }

        // Top 5 Hidangan Terlaris
        $topDishesRaw = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', Order::STATUS_CANCELLED)
            ->select(
                'order_items.item_name',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.subtotal) as total_revenue')
            )
            ->groupBy('order_items.item_name')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        $maxDishQty = max(1, (int) ($topDishesRaw->max('total_qty') ?? 1));
        $topDishes = $topDishesRaw->map(fn ($row) => [
            'name' => $row->item_name,
            'qty' => (int) $row->total_qty,
            'revenue' => (int) $row->total_revenue,
            'formatted_revenue' => 'Rp'.number_format((int) $row->total_revenue, 0, ',', '.'),
            'share_pct' => (int) round(((int) $row->total_qty / $maxDishQty) * 100),
        ]);

        // Monitor 4 Meja Hari Ini
        $todayReservations = Reservation::query()
            ->with('table')
            ->whereDate('reservation_date', $today)
            ->orderBy('time_slot')
            ->get();

        $activeTodayByTable = $todayReservations
            ->where('status', '!=', Reservation::STATUS_CANCELLED)
            ->groupBy('table_id');

        $tablesOverview = $activeTables->map(function (DiningTable $table) use ($activeTodayByTable) {
            $tableBookings = $activeTodayByTable->get($table->id, collect());

            return [
                'code' => $table->code,
                'name' => $table->name,
                'capacity' => $table->capacity,
                'zone' => $table->zone,
                'today_bookings' => $tableBookings->count(),
                'next_slot' => $tableBookings->first()?->time_slot,
            ];
        });

        $recentOrders = Order::query()
            ->with(['items', 'user'])
            ->latest()
            ->take(6)
            ->get();

        $hour = (int) $now->format('H');
        $greeting = match (true) {
            $hour < 11 => 'Selamat Pagi',
            $hour < 15 => 'Selamat Siang',
            $hour < 18 => 'Selamat Sore',
            default => 'Selamat Malam',
        };

        return view('admin.dashboard', [
            'greeting' => $greeting,
            'ordersTodayCount' => $ordersTodayCount,
            'newOrdersCount' => $newOrdersCount,
            'processingOrdersCount' => $processingOrdersCount,
            'readyOrdersCount' => $readyOrdersCount,
            'completedOrdersCount' => $completedOrdersCount,
            'revenueToday' => $revenueToday,
            'revenueYesterday' => $revenueYesterday,
            'revenueGrowthPct' => $revenueGrowthPct,
            'totalRevenue' => $totalRevenue,
            'averageOrderValue' => $averageOrderValue,
            'reservationsTodayCount' => $reservationsTodayCount,
            'activeTablesCount' => $activeTablesCount,
            'totalTablesCount' => $totalTablesCount,
            'totalSeatsCount' => $totalSeatsCount,
            'availableMenuCount' => $availableMenuCount,
            'totalMenuCount' => $totalMenuCount,
            'customersCount' => $customersCount,
            'sevenDayChart' => $sevenDayChart,
            'sevenDayRevenue' => $sevenDayRevenue,
            'topDishes' => $topDishes,
            'tablesOverview' => $tablesOverview,
            'recentOrders' => $recentOrders,
            'todayReservations' => $todayReservations,
        ]);
    }
}
