<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(SettingsService $settings): View
    {
        return view('admin.settings.edit', [
            'settings' => $settings->all(),
        ]);
    }

    public function update(UpdateSettingsRequest $request, SettingsService $settings): RedirectResponse
    {
        $data = $request->validated();

        $settings->setMany([
            'delivery_min_portions' => (int) $data['delivery_min_portions'],
            'delivery_min_amount' => (int) $data['delivery_min_amount'],
            'opening_time' => $data['opening_time'],
            'closing_time' => $data['closing_time'],
            'opening_days' => trim($data['opening_days']),
            'whatsapp_number' => preg_replace('/\D+/', '', $data['whatsapp_number']) ?: $data['whatsapp_number'],
            'phone_display' => trim($data['phone_display']),
            'address' => trim($data['address']),
            'maps_link_url' => $data['maps_link_url'] ?? $settings->get('maps_link_url'),
        ]);

        return back()->with('status', 'Pengaturan restoran berhasil disimpan dan langsung diterapkan.');
    }
}
