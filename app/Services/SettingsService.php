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
        'whatsapp_number' => '6285211527903',
        'phone_display' => '0852 1152 7903',
        'address' => 'Jl. Raya Puncak - Cianjur KM 79, Leuwimalang, Kec. Cisarua, Kabupaten Bogor, Jawa Barat 16750',
        'maps_embed_url' => 'https://maps.google.com/maps?q=Rm+Kapau+99+(Masakan+Padang),+Jl.+Raya+Puncak+-+Cianjur+No.km+79,+Leuwimalang,+Kec.+Cisarua,+Kabupaten+Bogor&hl=id&z=16&output=embed',
        'maps_link_url' => 'https://www.google.com/maps/place/rumah+makan+kapau+99/data=!4m2!3m1!1s0x2e69b63269c77177:0x43f40a5324f7a3a5',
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
        $raw = (string) $this->get('whatsapp_number', '6285211527903');
        $digits = preg_replace('/\D+/', '', $raw) ?: '6285211527903';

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
