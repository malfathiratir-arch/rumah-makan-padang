<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class MenuBrowser extends Component
{
    #[Url(as: 'kategori', except: '')]
    public string $categorySlug = '';

    #[Url(as: 'cari', except: '')]
    public string $search = '';

    #[Url(as: 'andalan', except: false)]
    public bool $onlySignature = false;

    #[Url(as: 'pedas', except: false)]
    public bool $onlySpicy = false;

    public string $orderType = Order::TYPE_PICKUP;

    // Modal detail hidangan bergaya GrabFood
    public ?int $modalItemId = null;

    public int $modalQuantity = 1;

    public string $modalNote = '';

    public function mount(): void
    {
        $cart = app(CartService::class);
        $this->orderType = $cart->getOrderType();
    }

    public function selectOrderType(string $type): void
    {
        if (! in_array($type, [Order::TYPE_PICKUP, Order::TYPE_DINE_IN, Order::TYPE_DELIVERY], true)) {
            return;
        }

        $this->orderType = $type;
        app(CartService::class)->setOrderType($type);
    }

    public function selectCategory(string $slug = ''): void
    {
        $this->categorySlug = $slug;
    }

    public function toggleSignature(): void
    {
        $this->onlySignature = ! $this->onlySignature;
    }

    public function toggleSpicy(): void
    {
        $this->onlySpicy = ! $this->onlySpicy;
    }

    public function resetFilters(): void
    {
        $this->categorySlug = '';
        $this->search = '';
        $this->onlySignature = false;
        $this->onlySpicy = false;
    }

    public function openItemModal(int $menuItemId): void
    {
        $item = MenuItem::query()->available()->find($menuItemId);
        if (! $item) {
            return;
        }

        $existing = app(CartService::class)->items()->firstWhere('id', $menuItemId);

        $this->modalItemId = $item->id;
        $this->modalQuantity = $existing ? (int) $existing['quantity'] : 1;
        $this->modalNote = $existing ? (string) ($existing['note'] ?? '') : '';
    }

    public function closeItemModal(): void
    {
        $this->modalItemId = null;
        $this->modalQuantity = 1;
        $this->modalNote = '';
    }

    public function incrementModalQty(): void
    {
        $this->modalQuantity = min(200, $this->modalQuantity + 1);
    }

    public function decrementModalQty(): void
    {
        $existing = $this->modalItemId
            ? app(CartService::class)->items()->firstWhere('id', $this->modalItemId)
            : null;
        $minQty = $existing ? 0 : 1;
        $this->modalQuantity = max($minQty, $this->modalQuantity - 1);
    }

    public function saveModalItem(): void
    {
        if (! $this->modalItemId) {
            return;
        }

        $cart = app(CartService::class);
        $cart->setItem($this->modalItemId, $this->modalQuantity, $this->modalNote);
        $summary = $cart->summary();

        $this->dispatch('cart-updated', totalPortions: $summary['total_portions']);
        $this->dispatch(
            'notify',
            message: $this->modalQuantity > 0
                ? 'Pesanan hidangan diperbarui.'
                : 'Hidangan dihapus dari keranjang.'
        );

        $this->closeItemModal();
    }

    public function addToCart(int $menuItemId): void
    {
        $cart = app(CartService::class);
        if ($cart->add($menuItemId, 1)) {
            $summary = $cart->summary();
            $this->dispatch('cart-updated', totalPortions: $summary['total_portions']);
            $this->dispatch('notify', message: 'Ditambahkan ke keranjang.');
        }
    }

    public function incrementItem(int $menuItemId): void
    {
        $cart = app(CartService::class);
        $existing = $cart->items()->firstWhere('id', $menuItemId);
        $cart->updateQuantity($menuItemId, ($existing['quantity'] ?? 0) + 1);
        $this->dispatch('cart-updated', totalPortions: $cart->summary()['total_portions']);
    }

    public function decrementItem(int $menuItemId): void
    {
        $cart = app(CartService::class);
        $existing = $cart->items()->firstWhere('id', $menuItemId);
        if ($existing) {
            $cart->updateQuantity($menuItemId, $existing['quantity'] - 1);
            $this->dispatch('cart-updated', totalPortions: $cart->summary()['total_portions']);
        }
    }

    public function removeItem(int $menuItemId): void
    {
        $cart = app(CartService::class);
        $cart->remove($menuItemId);
        $this->dispatch('cart-updated', totalPortions: $cart->summary()['total_portions']);
    }

    public function clearCart(): void
    {
        $cart = app(CartService::class);
        $cart->clear();
        $this->dispatch('cart-updated', totalPortions: 0);
        $this->dispatch('notify', message: 'Keranjang dikosongkan.');
    }

    #[On('cart-updated')]
    public function syncCart(): void
    {
        // Re-render agar kartu menu & keranjang sidebar selalu sinkron
    }

    public function render()
    {
        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount(['menuItems as available_items_count' => fn ($q) => $q->available()])
            ->get();

        $query = MenuItem::query()
            ->with('category')
            ->available()
            ->whereHas('category', fn ($q) => $q->active());

        if ($this->categorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $this->categorySlug));
        }

        if (trim($this->search) !== '') {
            $term = '%'.trim($this->search).'%';
            $query->where(function ($sub) use ($term): void {
                $sub->where('name', 'like', $term)
                    ->orWhere('subtitle', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        if ($this->onlySignature) {
            $query->where('is_signature', true);
        }

        if ($this->onlySpicy) {
            $query->where('is_spicy', true);
        }

        $items = $query
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $grouped = $items->groupBy('category_id');
        $cartSummary = app(CartService::class)->summary();
        $cartQuantities = $cartSummary['items']->pluck('quantity', 'id')->toArray();
        $cartNotes = $cartSummary['items']->pluck('note', 'id')->toArray();

        $modalItem = $this->modalItemId
            ? MenuItem::query()->with('category')->available()->find($this->modalItemId)
            : null;

        $hasActiveFilters = $this->categorySlug !== ''
            || trim($this->search) !== ''
            || $this->onlySignature
            || $this->onlySpicy;

        return view('livewire.menu-browser', [
            'categories' => $categories,
            'groupedItems' => $grouped,
            'totalFound' => $items->count(),
            'cartSummary' => $cartSummary,
            'cartQuantities' => $cartQuantities,
            'cartNotes' => $cartNotes,
            'modalItem' => $modalItem,
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }
}
