<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_SEATED = 'seated';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_CONFIRMED => 'Terkonfirmasi',
        self::STATUS_SEATED => 'Tamu Hadir',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_CANCELLED => 'Dibatalkan',
    ];

    protected $fillable = [
        'booking_code',
        'table_id',
        'reservation_date',
        'time_slot',
        'duration_minutes',
        'guest_count',
        'customer_name',
        'whatsapp_number',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'duration_minutes' => 'integer',
            'guest_count' => 'integer',
        ];
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class, 'table_id');
    }

    public function scopeOccupying(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_CONFIRMED, self::STATUS_SEATED]);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function getSlotRangeAttribute(): string
    {
        try {
            $start = Carbon::createFromFormat('H:i', $this->time_slot);
            $end = $start->copy()->addMinutes($this->duration_minutes ?: 90);

            return $start->format('H:i').' – '.$end->format('H:i').' WIB';
        } catch (\Throwable) {
            return $this->time_slot.' WIB';
        }
    }
}
