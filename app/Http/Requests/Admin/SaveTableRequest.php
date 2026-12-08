<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveTableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    public function rules(): array
    {
        $tableId = $this->route('table')?->id;

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tables', 'code')->ignore($tableId),
            ],
            'name' => ['required', 'string', 'max:80'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'zone' => ['required', 'string', 'max:60'],
            'pos_x' => ['required', 'numeric', 'min:-6', 'max:6'],
            'pos_z' => ['required', 'numeric', 'min:-5', 'max:5'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:200'],
        ];
    }
}
