<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Services\SettingsService;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            ['key' => 'restaurant_name', 'group' => 'general', 'label' => 'Nama Restoran'],
            ['key' => 'tagline', 'group' => 'general', 'label' => 'Tagline Brand'],
            ['key' => 'delivery_min_portions', 'group' => 'delivery', 'label' => 'Minimum Porsi Pengantaran'],
            ['key' => 'delivery_min_amount', 'group' => 'delivery', 'label' => 'Minimum Nominal Pengantaran (Rp)'],
            ['key' => 'opening_time', 'group' => 'hours', 'label' => 'Jam Buka'],
            ['key' => 'closing_time', 'group' => 'hours', 'label' => 'Jam Tutup'],
            ['key' => 'opening_days', 'group' => 'hours', 'label' => 'Hari Operasional'],
            ['key' => 'whatsapp_number', 'group' => 'contact', 'label' => 'Nomor WhatsApp Resmi'],
            ['key' => 'phone_display', 'group' => 'contact', 'label' => 'Nomor Telepon Tampilan'],
            ['key' => 'address', 'group' => 'contact', 'label' => 'Alamat Restoran'],
            ['key' => 'maps_embed_url', 'group' => 'contact', 'label' => 'URL Embed Peta'],
            ['key' => 'maps_link_url', 'group' => 'contact', 'label' => 'Tautan Google Maps'],
        ];

        foreach ($definitions as $def) {
            Setting::query()->updateOrCreate(
                ['key' => $def['key']],
                [
                    'value' => SettingsService::DEFAULTS[$def['key']] ?? '',
                    'group' => $def['group'],
                    'label' => $def['label'],
                ]
            );
        }

        app(SettingsService::class)->flush();
    }
}
