<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()->with('items')->latest();

        if ($request->filled('status') && array_key_exists($request->input('status'), Order::STATUSES)) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('q')) {
            $term = '%'.trim((string) $request->input('q')).'%';
            $query->where(function ($sub) use ($term): void {
                $sub->where('order_number', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('whatsapp_number', 'like', $term);
            });
        }

        $statusCounts = Order::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.orders.index', [
            'orders' => $query->paginate(15)->withQueryString(),
            'statusCounts' => $statusCounts,
        ]);
    }

    public function show(Order $order, OrderService $orderService): View
    {
        $order->load('items');

        return view('admin.orders.show', [
            'order' => $order,
            'whatsAppUrl' => $orderService->buildWhatsAppUrl($order),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $order->update(['status' => $validated['status']]);

        return back()->with('status', sprintf(
            'Status pesanan %s diperbarui menjadi %s.',
            $order->order_number,
            $order->status_label
        ));
    }
}
