<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MenuItem extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'subtitle',
        'description',
        'price',
        'image_path',
        'is_signature',
        'is_spicy',
        'spice_level',
        'is_available',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'is_signature' => 'boolean',
            'is_spicy' => 'boolean',
            'spice_level' => 'integer',
            'is_available' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_available', true);
    }

    public function scopeSignature(Builder $query): Builder
    {
        return $query->where('is_signature', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp'.number_format($this->price, 0, ',', '.');
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image_path) {
            return asset('images/menu/rendang.webp');
        }

        if (str_starts_with($this->image_path, 'http')) {
            return $this->image_path;
        }

        if (str_starts_with($this->image_path, 'storage/')) {
            return asset($this->image_path);
        }

        if (str_starts_with($this->image_path, 'menu/')) {
            return Storage::url($this->image_path);
        }

        return asset(ltrim($this->image_path, '/'));
    }

    public function getSpiceLabelAttribute(): ?string
    {
        if (! $this->is_spicy) {
            return null;
        }

        return match ($this->spice_level) {
            1 => 'Pedas Halus',
            2 => 'Pedas Kapau',
            3 => 'Pedas Nampol',
            default => 'Pedas',
        };
    }
}
