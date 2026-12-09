<?php

namespace App\Services;

use App\Models\DiningTable;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    public const SLOT_DURATION_MINUTES = 90;

    public function __construct(
        private readonly SettingsService $settings,
        private readonly AdminPushService $adminPush
    ) {}

    /**
     * Hasilkan daftar slot per 1,5 jam berdasarkan jam operasional restoran.
     *
     * @return array<int, array{time: string, label: string, is_past: bool}>
     */
    public function generateSlots(?string $date = null): array
    {
        $targetDate = $date ? Carbon::parse($date)->startOfDay() : now()->startOfDay();
        $openStr = $this->settings->openingTime();
        $closeStr = $this->settings->closingTime();

        try {
            $cursor = Carbon::createFromFormat('Y-m-d H:i', $targetDate->toDateString().' '.$openStr);
            $closing = Carbon::createFromFormat('Y-m-d H:i', $targetDate->toDateString().' '.$closeStr);
        } catch (\Throwable) {
            $cursor = $targetDate->copy()->setTime(10, 0);
            $closing = $targetDate->copy()->setTime(22, 0);
        }

        $nowCutoff = now()->addMinutes(20);
        $slots = [];

        while ($cursor->copy()->addMinutes(self::SLOT_DURATION_MINUTES)->lte($closing)) {
            $end = $cursor->copy()->addMinutes(self::SLOT_DURATION_MINUTES);
            $slots[] = [
                'time' => $cursor->format('H:i'),
                'end_time' => $end->format('H:i'),
                'label' => $cursor->format('H:i').' – '.$end->format('H:i'),
                'is_past' => $cursor->lt($nowCutoff),
            ];

            $cursor->addMinutes(self::SLOT_DURATION_MINUTES);
        }

        return $slots;
    }

    public function getDefaultSlotForDate(string $date): string
    {
        $slots = $this->generateSlots($date);

        foreach ($slots as $slot) {
            if (! $slot['is_past']) {
                return $slot['time'];
            }
        }

        return $slots[0]['time'] ?? '11:30';
    }

    public function getAvailability(string $date, string $timeSlot, int $guestCount): array
    {
        $tables = DiningTable::query()
            ->active()
            ->orderBy('code')
            ->get();

        $bookedTableIds = Reservation::query()
            ->occupying()
            ->whereDate('reservation_date', $date)
            ->where('time_slot', $timeSlot)
            ->pluck('table_id')
            ->all();

        $bookedLookup = array_flip($bookedTableIds);
        $mappedTables = [];
        $availableCount = 0;

        foreach ($tables as $table) {
            $isBooked = isset($bookedLookup[$table->id]);
            $fitsGuests = $table->capacity >= $guestCount;

            if ($isBooked) {
                $state = 'booked';
            } elseif (! $fitsGuests) {
                $state = 'too_small';
            } else {
                $state = 'available';
                $availableCount++;
            }

            $mappedTables[] = [
                'id' => $table->id,
                'code' => $table->code,
                'name' => $table->name,
                'capacity' => $table->capacity,
                'zone' => $table->zone,
                'pos_x' => (float) $table->pos_x,
                'pos_z' => (float) $table->pos_z,
                'notes' => $table->notes,
                'state' => $state, // available, booked, too_small
                'selectable' => $state === 'available',
            ];
        }

        $maxCapacity = (int) ($tables->max('capacity') ?? 0);
        $allFull = $availableCount === 0;
        $nearestSlots = $allFull && $guestCount <= $maxCapacity
            ? $this->findNearestAvailableSlots($date, $timeSlot, $guestCount)
            : [];

        return [
            'tables' => $mappedTables,
            'available_count' => $availableCount,
            'max_capacity' => $maxCapacity,
            'all_full' => $allFull,
            'exceeds_max_capacity' => $guestCount > $maxCapacity && $maxCapacity > 0,
            'nearest_slots' => $nearestSlots,
        ];
    }

    /**
     * Cari maksimal 4 slot terdekat yang masih memiliki meja cocok untuk jumlah tamu.
     *
     * @return array<int, array{date: string, date_label: string, time_slot: string, slot_label: string, available_tables: int}>
     */
    public function findNearestAvailableSlots(string $fromDate, string $requestedSlot, int $guestCount, int $limit = 4): array
    {
        $eligibleTableIds = DiningTable::query()
            ->active()
            ->where('capacity', '>=', $guestCount)
            ->pluck('id');

        if ($eligibleTableIds->isEmpty()) {
            return [];
        }

        $eligibleTotal = $eligibleTableIds->count();
        $suggestions = [];
        $startDay = Carbon::parse($fromDate)->startOfDay();

        for ($dayOffset = 0; $dayOffset <= 3 && count($suggestions) < $limit; $dayOffset++) {
            $checkDate = $startDay->copy()->addDays($dayOffset);
            $dateStr = $checkDate->toDateString();
            $slots = $this->generateSlots($dateStr);

            $reservationsBySlot = Reservation::query()
                ->occupying()
                ->whereDate('reservation_date', $dateStr)
                ->whereIn('table_id', $eligibleTableIds)
                ->get()
                ->groupBy('time_slot');

            foreach ($slots as $slot) {
                if ($slot['is_past']) {
                    continue;
                }

                if ($dayOffset === 0 && $slot['time'] === $requestedSlot) {
                    continue;
                }

                $bookedCount = $reservationsBySlot->get($slot['time'])?->pluck('table_id')->unique()->count() ?? 0;
                $freeCount = $eligibleTotal - $bookedCount;

                if ($freeCount > 0) {
                    $suggestions[] = [
                        'date' => $dateStr,
                        'date_label' => $checkDate->locale('id')->translatedFormat('l, d M Y'),
                        'time_slot' => $slot['time'],
                        'slot_label' => $slot['label'].' WIB',
                        'available_tables' => $freeCount,
                    ];

                    if (count($suggestions) >= $limit) {
                        break;
                    }
                }
            }
        }

        return $suggestions;
    }

    public function createReservation(array $data): Reservation
    {
        $validSlots = collect($this->generateSlots($data['reservation_date']))
            ->filter(static fn (array $slot) => ! $slot['is_past'])
            ->pluck('time')
            ->all();

        if (! in_array($data['time_slot'], $validSlots, true)) {
            throw ValidationException::withMessages([
                'time_slot' => 'Slot waktu yang dipilih sudah lewat atau di luar jam operasional.',
            ]);
        }

        $reservation = DB::transaction(function () use ($data): Reservation {
            $table = DiningTable::query()->active()->find($data['table_id']);

            if (! $table) {
                throw ValidationException::withMessages([
                    'selectedTableId' => 'Meja yang dipilih tidak ditemukan atau sedang nonaktif.',
                ]);
            }

            if ($table->capacity < (int) $data['guest_count']) {
                throw ValidationException::withMessages([
                    'selectedTableId' => sprintf(
                        '%s hanya berkapasitas %d orang. Pilih meja dengan kapasitas lebih besar.',
                        $table->name,
                        $table->capacity
                    ),
                ]);
            }

            $alreadyBooked = Reservation::query()
                ->occupying()
                ->where('table_id', $table->id)
                ->whereDate('reservation_date', $data['reservation_date'])
                ->where('time_slot', $data['time_slot'])
                ->exists();

            if ($alreadyBooked) {
                throw ValidationException::withMessages([
                    'selectedTableId' => 'Maaf, meja tersebut baru saja dipesan tamu lain pada slot waktu ini. Silakan pilih meja atau slot lain.',
                ]);
            }

            return Reservation::query()->create([
                'booking_code' => $this->generateBookingCode(),
                'table_id' => $table->id,
                'reservation_date' => $data['reservation_date'],
                'time_slot' => $data['time_slot'],
                'duration_minutes' => self::SLOT_DURATION_MINUTES,
                'guest_count' => (int) $data['guest_count'],
                'customer_name' => trim($data['customer_name']),
                'whatsapp_number' => trim($data['whatsapp_number']),
                'notes' => isset($data['notes']) && trim((string) $data['notes']) !== '' ? trim((string) $data['notes']) : null,
                'status' => Reservation::STATUS_CONFIRMED,
            ])->load('table');
        });

        $this->adminPush->broadcastReservation($reservation);

        return $reservation;
    }

    public function buildWhatsAppUrl(Reservation $reservation): string
    {
        $reservation->loadMissing('table');
        $phone = $this->settings->whatsappNumber();

        $lines = [
            'Halo KAPAU 99, saya ingin mengonfirmasi reservasi meja berikut:',
            '',
            'Kode Reservasi: '.$reservation->booking_code,
            'Nama: '.$reservation->customer_name,
            'Tanggal: '.$reservation->reservation_date->locale('id')->translatedFormat('l, d F Y'),
            'Waktu: '.$reservation->slot_range,
            'Meja: '.($reservation->table?->name ?? '-').' ('.($reservation->table?->code ?? '-').')',
            'Jumlah Tamu: '.$reservation->guest_count.' orang',
        ];

        if ($reservation->notes) {
            $lines[] = 'Catatan: '.$reservation->notes;
        }

        return 'https://wa.me/'.$phone.'?text='.rawurlencode(implode("\n", $lines));
    }

    private function generateBookingCode(): string
    {
        $prefix = 'RSV-'.now()->format('Ymd').'-';
        $last = Reservation::query()
            ->where('booking_code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->first();

        $next = 1;
        if ($last) {
            $parts = explode('-', $last->booking_code);
            $next = ((int) end($parts)) + 1;
        }

        return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
