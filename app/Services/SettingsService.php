<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SettingsService
{
    private const CACHE_KEY = 'kapau99.settings.all';

    public const DEFAULTS = [
        'restaurant_name' => 'KAPAU 99',
        'tagline' => 'Nasi Padang Premium · Warisan Dapur Kapau, Bukittinggi',
        'delivery_min_portions' => '20',
        'delivery_min_amount' => '1000000',
        'opening_time' => '10:00',
        'closing_time' => '22:00',
        'opening_days' => 'Setiap Hari, Senin – Minggu',
        'whatsapp_number' => '6281299009999',
        'phone_display' => '021-7279-0099',
        'address' => 'Jl. Wijaya IX No. 19, Kebayoran Baru, Jakarta Selatan 12160',
        'maps_embed_url' => 'https://www.openstreetmap.org/export/embed.html?bbox=106.7985%2C-6.2528%2C106.8095%2C-6.2452&layer=mapnik&marker=-6.2490%2C106.8040',
        'maps_link_url' => 'https://www.google.com/maps/search/?api=1&query=Jl.+Wijaya+IX+Kebayoran+Baru+Jakarta+Selatan',
    ];

    public function all(): array
    {
        if (! Schema::hasTable('settings')) {
            return self::DEFAULTS;
        }

        return Cache::remember(self::CACHE_KEY, now()->addHours(6), function (): array {
            $stored = Setting::query()->pluck('value', 'key')->toArray();

            return array_merge(self::DEFAULTS, $stored);
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        return $all[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    public function set(string $key, mixed $value, string $group = 'general', ?string $label = null): void
    {
        Setting::query()->updateOrCreate(
            ['key' => $key],
            array_filter([
                'value' => $value !== null ? (string) $value : null,
                'group' => $group,
                'label' => $label,
            ], static fn ($v, $k) => $k === 'value' || $v !== null, ARRAY_FILTER_USE_BOTH)
        );

        $this->flush();
    }

    public function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value !== null ? (string) $value : null]
            );
        }

        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    public function deliveryMinPortions(): int
    {
        return max(1, (int) $this->get('delivery_min_portions', 20));
    }

    public function deliveryMinAmount(): int
    {
        return max(0, (int) $this->get('delivery_min_amount', 1000000));
    }

    public function openingTime(): string
    {
        return (string) $this->get('opening_time', '10:00');
    }

    public function closingTime(): string
    {
        return (string) $this->get('closing_time', '22:00');
    }

    public function openingHoursDisplay(): string
    {
        return $this->openingTime().' – '.$this->closingTime().' WIB';
    }

    public function whatsappNumber(): string
    {
        $raw = (string) $this->get('whatsapp_number', '6281299009999');
        $digits = preg_replace('/\D+/', '', $raw) ?: '6281299009999';

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }

    public function formattedDeliveryMinAmount(): string
    {
        return 'Rp'.number_format($this->deliveryMinAmount(), 0, ',', '.');
    }
}
