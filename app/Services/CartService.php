<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\Order;
use Illuminate\Support\Collection;

class CartService
{
    private const SESSION_KEY = 'kapau99_cart';

    private const ORDER_TYPE_KEY = 'kapau99_order_type';

    public function __construct(
        private readonly SettingsService $settings
    ) {}

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function items(): Collection
    {
        $raw = session()->get(self::SESSION_KEY, []);

        if (empty($raw)) {
            return collect();
        }

        $menuIds = array_keys($raw);
        $menuItems = MenuItem::query()
            ->with('category')
            ->whereIn('id', $menuIds)
            ->get()
            ->keyBy('id');

        $validCart = [];
        $hydrated = collect();

        foreach ($raw as $menuId => $entry) {
            $menu = $menuItems->get((int) $menuId);
            if (! $menu || ! $menu->is_available) {
                continue;
            }

            $qty = max(1, min(200, (int) ($entry['quantity'] ?? 1)));
            $note = trim((string) ($entry['note'] ?? ''));
            $validCart[$menu->id] = [
                'quantity' => $qty,
                'note' => $note !== '' ? mb_substr($note, 0, 140) : '',
            ];

            $hydrated->push([
                'id' => $menu->id,
                'name' => $menu->name,
                'slug' => $menu->slug,
                'category_name' => $menu->category?->name ?? '',
                'price' => $menu->price,
                'formatted_price' => $menu->formatted_price,
                'image_url' => $menu->image_url,
                'quantity' => $qty,
                'note' => $validCart[$menu->id]['note'],
                'subtotal' => $menu->price * $qty,
                'formatted_subtotal' => 'Rp'.number_format($menu->price * $qty, 0, ',', '.'),
            ]);
        }

        if (count($validCart) !== count($raw)) {
            session()->put(self::SESSION_KEY, $validCart);
        }

        return $hydrated;
    }

    public function add(int $menuItemId, int $quantity = 1, ?string $note = null): bool
    {
        $menu = MenuItem::query()->available()->find($menuItemId);
        if (! $menu) {
            return false;
        }

        $cart = session()->get(self::SESSION_KEY, []);
        $current = (int) ($cart[$menuItemId]['quantity'] ?? 0);
        $existingNote = trim((string) ($cart[$menuItemId]['note'] ?? ''));
        $cleanNote = $note !== null ? mb_substr(trim($note), 0, 140) : $existingNote;

        $cart[$menuItemId] = [
            'quantity' => min(200, max(1, $current + $quantity)),
            'note' => $cleanNote,
        ];

        session()->put(self::SESSION_KEY, $cart);

        return true;
    }

    public function setItem(int $menuItemId, int $quantity, ?string $note = null): bool
    {
        $menu = MenuItem::query()->available()->find($menuItemId);
        if (! $menu) {
            return false;
        }

        $cart = session()->get(self::SESSION_KEY, []);

        if ($quantity <= 0) {
            unset($cart[$menuItemId]);
        } else {
            $cart[$menuItemId] = [
                'quantity' => min(200, $quantity),
                'note' => $note !== null ? mb_substr(trim($note), 0, 140) : trim((string) ($cart[$menuItemId]['note'] ?? '')),
            ];
        }

        session()->put(self::SESSION_KEY, $cart);

        return true;
    }

    public function updateQuantity(int $menuItemId, int $quantity): void
    {
        $cart = session()->get(self::SESSION_KEY, []);

        if ($quantity <= 0) {
            unset($cart[$menuItemId]);
        } elseif (isset($cart[$menuItemId])) {
            $cart[$menuItemId]['quantity'] = min(200, $quantity);
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(int $menuItemId): void
    {
        $cart = session()->get(self::SESSION_KEY, []);
        unset($cart[$menuItemId]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function getOrderType(): string
    {
        $saved = (string) session()->get(self::ORDER_TYPE_KEY, Order::TYPE_PICKUP);

        return in_array($saved, [Order::TYPE_PICKUP, Order::TYPE_DINE_IN, Order::TYPE_DELIVERY], true)
            ? $saved
            : Order::TYPE_PICKUP;
    }

    public function setOrderType(string $type): void
    {
        if (in_array($type, [Order::TYPE_PICKUP, Order::TYPE_DINE_IN, Order::TYPE_DELIVERY], true)) {
            session()->put(self::ORDER_TYPE_KEY, $type);
        }
    }

    public function summary(): array
    {
        $items = $this->items();
        $totalPortions = (int) $items->sum('quantity');
        $totalAmount = (int) $items->sum('subtotal');

        $minPortions = $this->settings->deliveryMinPortions();
        $minAmount = $this->settings->deliveryMinAmount();

        $eligibleByPortions = $totalPortions >= $minPortions;
        $eligibleByAmount = $minAmount > 0 && $totalAmount >= $minAmount;
        $isDeliveryEligible = $totalPortions > 0 && ($eligibleByPortions || $eligibleByAmount);

        $portionsRemaining = max(0, $minPortions - $totalPortions);
        $amountRemaining = max(0, $minAmount - $totalAmount);

        $portionProgress = $minPortions > 0 ? min(100, (int) round(($totalPortions / $minPortions) * 100)) : 0;
        $amountProgress = $minAmount > 0 ? min(100, (int) round(($totalAmount / $minAmount) * 100)) : 0;

        return [
            'items' => $items,
            'total_portions' => $totalPortions,
            'total_amount' => $totalAmount,
            'formatted_total' => 'Rp'.number_format($totalAmount, 0, ',', '.'),
            'min_portions' => $minPortions,
            'min_amount' => $minAmount,
            'formatted_min_amount' => 'Rp'.number_format($minAmount, 0, ',', '.'),
            'is_delivery_eligible' => $isDeliveryEligible,
            'portions_remaining' => $portionsRemaining,
            'amount_remaining' => $amountRemaining,
            'formatted_amount_remaining' => 'Rp'.number_format($amountRemaining, 0, ',', '.'),
            'delivery_progress' => max($portionProgress, $amountProgress),
        ];
    }
}
