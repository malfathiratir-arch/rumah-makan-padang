<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartDrawer extends Component
{
    public bool $open = false;

    #[On('open-cart-drawer')]
    public function openDrawer(): void
    {
        $this->open = true;
    }

    #[On('cart-add')]
    public function addItem(int $menuItemId, int $quantity = 1): void
    {
        $cart = app(CartService::class);
        if ($cart->add($menuItemId, $quantity)) {
            $summary = $cart->summary();
            $this->dispatch('cart-updated', totalPortions: $summary['total_portions']);
            $this->dispatch('notify', message: 'Hidangan ditambahkan ke keranjang.');
        }
    }

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        // Trigger re-render agar isi drawer selalu sinkron
    }

    public function increment(int $menuItemId): void
    {
        $cart = app(CartService::class);
        $item = $cart->items()->firstWhere('id', $menuItemId);
        if ($item) {
            $cart->updateQuantity($menuItemId, $item['quantity'] + 1);
            $this->syncState($cart);
        }
    }

    public function decrement(int $menuItemId): void
    {
        $cart = app(CartService::class);
        $item = $cart->items()->firstWhere('id', $menuItemId);
        if ($item) {
            $cart->updateQuantity($menuItemId, $item['quantity'] - 1);
            $this->syncState($cart);
        }
    }

    public function removeItem(int $menuItemId): void
    {
        $cart = app(CartService::class);
        $cart->remove($menuItemId);
        $this->syncState($cart);
    }

    public function clearCart(): void
    {
        $cart = app(CartService::class);
        $cart->clear();
        $this->syncState($cart);
    }

    private function syncState(CartService $cart): void
    {
        $summary = $cart->summary();
        $this->dispatch('cart-updated', totalPortions: $summary['total_portions']);
    }

    public function render()
    {
        return view('livewire.cart-drawer', [
            'summary' => app(CartService::class)->summary(),
        ]);
    }
}
