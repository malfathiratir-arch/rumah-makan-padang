<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        return [
            'delivery_min_portions' => ['required', 'integer', 'min:1', 'max:500'],
            'delivery_min_amount' => ['required', 'integer', 'min:0', 'max:50000000'],
            'opening_time' => ['required', 'date_format:H:i'],
            'closing_time' => ['required', 'date_format:H:i'],
            'opening_days' => ['required', 'string', 'max:120'],
            'whatsapp_number' => ['required', 'string', 'min:9', 'max:25'],
            'phone_display' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'maps_link_url' => ['nullable', 'url', 'max:500'],
        ];
    }
}
