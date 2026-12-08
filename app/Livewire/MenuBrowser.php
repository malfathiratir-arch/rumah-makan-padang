<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\MenuItem;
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

    #[On('cart-updated')]
    public function syncCart(): void
    {
        // Re-render untuk menyinkronkan jumlah inline di kartu menu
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
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }
}
