<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const TYPE_PICKUP = 'pickup';

    public const TYPE_DINE_IN = 'dine_in';

    public const TYPE_DELIVERY = 'delivery';

    public const STATUS_NEW = 'new';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_READY = 'ready';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_NEW => 'Baru',
        self::STATUS_PROCESSING => 'Diproses',
        self::STATUS_READY => 'Siap',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_CANCELLED => 'Batal',
    ];

    public const TYPES = [
        self::TYPE_PICKUP => 'Ambil di Tempat',
        self::TYPE_DINE_IN => 'Makan di Tempat',
        self::TYPE_DELIVERY => 'Antar (Pesanan Besar)',
    ];

    protected $fillable = [
        'user_id',
        'order_number',
        'order_type',
        'customer_name',
        'whatsapp_number',
        'pickup_time',
        'delivery_address',
        'notes',
        'total_portions',
        'total_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_portions' => 'integer',
            'total_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->order_type] ?? ucfirst($this->order_type);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp'.number_format($this->total_amount, 0, ',', '.');
    }
}
