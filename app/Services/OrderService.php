<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private readonly CartService $cart,
        private readonly SettingsService $settings,
        private readonly AdminPushService $adminPush
    ) {}

    public function createFromCart(array $data): Order
    {
        $summary = $this->cart->summary();

        if ($summary['items']->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang pesanan Anda masih kosong. Pilih hidangan terlebih dahulu.',
            ]);
        }

        $orderType = $data['order_type'] ?? Order::TYPE_PICKUP;

        if ($orderType === Order::TYPE_DELIVERY && ! $summary['is_delivery_eligible']) {
            throw ValidationException::withMessages([
                'order_type' => sprintf(
                    'Pengantaran khusus pesanan besar (minimal %d porsi atau total %s). Untuk pesanan biasa, silakan pilih Ambil di Tempat atau Makan di Tempat.',
                    $summary['min_portions'],
                    $summary['formatted_min_amount']
                ),
            ]);
        }

        $itemNotes = $summary['items']
            ->filter(fn (array $item) => ! empty($item['note']))
            ->map(fn (array $item) => $item['name'].': '.$item['note'])
            ->values()
            ->all();

        $generalNotes = isset($data['notes']) ? trim((string) $data['notes']) : '';
        $combinedNotes = collect(array_merge($itemNotes, $generalNotes !== '' ? [$generalNotes] : []))
            ->implode(' | ');

        $order = DB::transaction(function () use ($data, $summary, $orderType, $combinedNotes): Order {
            $order = Order::query()->create([
                'user_id' => $data['user_id'] ?? Auth::id(),
                'order_number' => $this->generateOrderNumber(),
                'order_type' => $orderType,
                'customer_name' => trim($data['customer_name']),
                'whatsapp_number' => trim($data['whatsapp_number']),
                'pickup_time' => trim($data['pickup_time']),
                'delivery_address' => $orderType === Order::TYPE_DELIVERY ? trim((string) ($data['delivery_address'] ?? '')) : null,
                'notes' => $combinedNotes !== '' ? $combinedNotes : null,
                'total_portions' => $summary['total_portions'],
                'total_amount' => $summary['total_amount'],
                'status' => Order::STATUS_NEW,
            ]);

            foreach ($summary['items'] as $item) {
                $order->items()->create([
                    'menu_item_id' => $item['id'],
                    'item_name' => $item['name'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $order->load('items');
        });

        $this->cart->clear();
        $this->adminPush->broadcastOrder($order);

        return $order;
    }

    public function buildWhatsAppUrl(Order $order): string
    {
        $order->loadMissing('items');
        $phone = $this->settings->whatsappNumber();

        $lines = [
            'Halo KAPAU 99, saya ingin mengonfirmasi pesanan berikut:',
            '',
            'Nomor Pesanan: '.$order->order_number,
            'Nama: '.$order->customer_name,
            'Layanan: '.$order->type_label,
            'Waktu: '.$order->pickup_time,
        ];

        if ($order->order_type === Order::TYPE_DELIVERY && $order->delivery_address) {
            $lines[] = 'Alamat Pengantaran: '.$order->delivery_address;
        }

        $lines[] = '';
        $lines[] = 'Rincian Pesanan:';

        foreach ($order->items as $item) {
            $lines[] = sprintf('- %s x%d (%s)', $item->item_name, $item->quantity, $item->formatted_subtotal);
        }

        $lines[] = '';
        $lines[] = sprintf('Total (%d porsi): %s', $order->total_portions, $order->formatted_total);

        if ($order->notes) {
            $lines[] = 'Catatan: '.$order->notes;
        }

        return 'https://wa.me/'.$phone.'?text='.rawurlencode(implode("\n", $lines));
    }

    private function generateOrderNumber(): string
    {
        $prefix = 'K99-'.now()->format('Ymd').'-';
        $lastOrder = Order::query()
            ->where('order_number', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->first();

        $nextSequence = 1;
        if ($lastOrder) {
            $parts = explode('-', $lastOrder->order_number);
            $nextSequence = ((int) end($parts)) + 1;
        }

        return $prefix.str_pad((string) $nextSequence, 4, '0', STR_PAD_LEFT);
    }
}
