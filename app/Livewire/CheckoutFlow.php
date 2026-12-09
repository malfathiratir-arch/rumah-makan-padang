<?php

namespace App\Livewire;

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Models\MenuItem;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class CheckoutFlow extends Component
{
    public string $order_type = Order::TYPE_PICKUP;

    public string $customer_name = '';

    public string $whatsapp_number = '';

    public string $pickup_preset = 'secepatnya';

    public string $custom_pickup_time = '';

    public string $delivery_address = '';

    public string $notes = '';

    public ?int $completedOrderId = null;

    public function mount(): void
    {
        $cart = app(CartService::class);
        $summary = $cart->summary();
        $preferred = $cart->getOrderType();

        if ($preferred === Order::TYPE_DELIVERY && ! $summary['is_delivery_eligible']) {
            $this->order_type = Order::TYPE_PICKUP;
        } else {
            $this->order_type = $preferred;
        }

        if (Auth::check()) {
            $this->customer_name = (string) Auth::user()->name;
        }

        $this->custom_pickup_time = now()->addHour()->format('Y-m-d\TH:i');
    }

    #[On('cart-updated')]
    public function syncOrderTypeWithCart(): void
    {
        $summary = app(CartService::class)->summary();

        if ($this->order_type === Order::TYPE_DELIVERY && ! $summary['is_delivery_eligible']) {
            $this->order_type = Order::TYPE_PICKUP;
            app(CartService::class)->setOrderType(Order::TYPE_PICKUP);
            $this->dispatch('notify', message: 'Opsi Antar dinonaktifkan karena pesanan di bawah batas pesanan besar.');
        }
    }

    public function selectOrderType(string $type): void
    {
        $summary = app(CartService::class)->summary();

        if ($type === Order::TYPE_DELIVERY && ! $summary['is_delivery_eligible']) {
            $this->dispatch('notify', message: sprintf(
                'Pengantaran khusus pesanan besar (min. %d porsi atau %s).',
                $summary['min_portions'],
                $summary['formatted_min_amount']
            ));

            return;
        }

        if (in_array($type, [Order::TYPE_PICKUP, Order::TYPE_DINE_IN, Order::TYPE_DELIVERY], true)) {
            $this->order_type = $type;
            app(CartService::class)->setOrderType($type);
            $this->resetErrorBag('order_type');
        }
    }

    public function incrementItem(int $menuItemId): void
    {
        $cart = app(CartService::class);
        $item = $cart->items()->firstWhere('id', $menuItemId);
        if ($item) {
            $cart->updateQuantity($menuItemId, $item['quantity'] + 1);
            $this->afterCartMutated($cart);
        }
    }

    public function decrementItem(int $menuItemId): void
    {
        $cart = app(CartService::class);
        $item = $cart->items()->firstWhere('id', $menuItemId);
        if ($item) {
            $cart->updateQuantity($menuItemId, $item['quantity'] - 1);
            $this->afterCartMutated($cart);
        }
    }

    public function removeItem(int $menuItemId): void
    {
        $cart = app(CartService::class);
        $cart->remove($menuItemId);
        $this->afterCartMutated($cart);
    }

    public function quickAdd(int $menuItemId): void
    {
        $cart = app(CartService::class);
        if ($cart->add($menuItemId, 1)) {
            $this->afterCartMutated($cart);
            $this->dispatch('notify', message: 'Pelengkap ditambahkan ke pesanan.');
        }
    }

    private function afterCartMutated(CartService $cart): void
    {
        $summary = $cart->summary();
        if ($this->order_type === Order::TYPE_DELIVERY && ! $summary['is_delivery_eligible']) {
            $this->order_type = Order::TYPE_PICKUP;
            $cart->setOrderType(Order::TYPE_PICKUP);
        }
        $this->dispatch('cart-updated', totalPortions: $summary['total_portions']);
    }

    public function submitOrder(): void
    {
        if (! Auth::check()) {
            $this->addError('auth', 'Silakan masuk menggunakan akun Google atau email terlebih dahulu sebelum membuat pesanan.');
            $this->dispatch('notify', message: 'Masuk terlebih dahulu untuk memesan.');

            return;
        }

        if (! Auth::user()->is_admin && Auth::user()->email_verified_at === null) {
            $this->addError('auth', 'Silakan verifikasi kode 6 digit di Gmail Anda terlebih dahulu sebelum membuat pesanan.');
            $this->dispatch('notify', message: 'Verifikasi email Gmail Anda terlebih dahulu.');

            return;
        }

        $pickupTimeText = match ($this->pickup_preset) {
            'secepatnya' => 'Secepatnya (± 30 menit · Hari ini)',
            'siang' => 'Makan Siang (12:00 – 13:00 WIB · Hari ini)',
            'sore' => 'Sore Hari (16:30 – 17:30 WIB · Hari ini)',
            'malam' => 'Makan Malam (19:00 – 20:00 WIB · Hari ini)',
            default => $this->custom_pickup_time !== ''
                ? \Carbon\Carbon::parse($this->custom_pickup_time)->locale('id')->translatedFormat('d M Y, H:i').' WIB'
                : '',
        };

        $this->validate([
            'order_type' => ['required', 'in:pickup,dine_in,delivery'],
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'whatsapp_number' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,18}$/'],
            'pickup_preset' => ['required', 'in:secepatnya,siang,sore,malam,jadwal'],
            'custom_pickup_time' => ['required_if:pickup_preset,jadwal', 'nullable', 'date'],
            'delivery_address' => ['required_if:order_type,delivery', 'nullable', 'string', 'min:10', 'max:400'],
            'notes' => ['nullable', 'string', 'max:400'],
        ], [
            'customer_name.required' => 'Nama pemesan wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi untuk konfirmasi pesanan.',
            'whatsapp_number.regex' => 'Masukkan nomor WhatsApp yang valid (minimal 9 digit angka).',
            'custom_pickup_time.required_if' => 'Pilih tanggal dan jam pengambilan atau pengiriman.',
            'delivery_address.required_if' => 'Alamat lengkap pengantaran wajib diisi untuk pesanan besar.',
            'delivery_address.min' => 'Tuliskan alamat pengantaran secara lebih lengkap.',
        ]);

        $order = app(OrderService::class)->createFromCart([
            'user_id' => Auth::id(),
            'order_type' => $this->order_type,
            'customer_name' => $this->customer_name,
            'whatsapp_number' => $this->whatsapp_number,
            'pickup_time' => $pickupTimeText,
            'delivery_address' => $this->delivery_address,
            'notes' => $this->notes,
        ]);

        $this->completedOrderId = $order->id;
        $this->dispatch('cart-updated', totalPortions: 0);
        $this->dispatch('notify', message: 'Pesanan '.$order->order_number.' berhasil tercatat.');
    }

    public function startNewOrder(): void
    {
        $this->reset([
            'completedOrderId',
            'whatsapp_number',
            'delivery_address',
            'notes',
        ]);
        $this->customer_name = Auth::check() ? (string) Auth::user()->name : '';
        $this->order_type = Order::TYPE_PICKUP;
        $this->pickup_preset = 'secepatnya';
    }

    public function render()
    {
        $summary = app(CartService::class)->summary();
        $completedOrder = $this->completedOrderId
            ? Order::query()->with('items')->find($this->completedOrderId)
            : null;

        $whatsAppUrl = $completedOrder
            ? app(OrderService::class)->buildWhatsAppUrl($completedOrder)
            : null;

        $quickComplements = MenuItem::query()
            ->available()
            ->whereIn('slug', ['nasi-putih-beras-solok', 'sambal-lado-mudo', 'kerupuk-jangek-kuah', 'teh-talua-asli-minang'])
            ->get();

        $recentUserOrders = Auth::check()
            ? Order::query()
                ->where('user_id', Auth::id())
                ->latest()
                ->take(3)
                ->get()
            : collect();

        return view('livewire.checkout-flow', [
            'summary' => $summary,
            'completedOrder' => $completedOrder,
            'whatsAppUrl' => $whatsAppUrl,
            'quickComplements' => $quickComplements,
            'recentUserOrders' => $recentUserOrders,
            'googleConfigured' => GoogleAuthController::isConfigured(),
        ]);
    }
}
