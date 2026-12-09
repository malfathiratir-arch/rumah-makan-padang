<?php

namespace App\Livewire;

use App\Models\DiningTable;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class TableReservation extends Component
{
    public string $reservationDate = '';

    public string $timeSlot = '';

    public int $guestCount = 2;

    public ?int $selectedTableId = null;

    public string $customer_name = '';

    public string $whatsapp_number = '';

    public string $notes = '';

    public ?int $completedReservationId = null;

    public function mount(): void
    {
        $service = app(ReservationService::class);
        $this->reservationDate = now()->toDateString();
        $this->timeSlot = $service->getDefaultSlotForDate($this->reservationDate);

        // Jika seluruh slot hari ini sudah lewat, arahkan otomatis ke besok
        $slots = $service->generateSlots($this->reservationDate);
        $hasUpcomingToday = collect($slots)->contains(fn ($s) => ! $s['is_past']);
        if (! $hasUpcomingToday) {
            $this->reservationDate = now()->addDay()->toDateString();
            $this->timeSlot = $service->getDefaultSlotForDate($this->reservationDate);
        }

        if (Auth::check() && $this->customer_name === '') {
            $this->customer_name = (string) Auth::user()->name;
        }
    }

    public function updatedReservationDate(): void
    {
        $service = app(ReservationService::class);
        $slots = $service->generateSlots($this->reservationDate);
        $validTimes = collect($slots)->where('is_past', false)->pluck('time')->all();

        if (! in_array($this->timeSlot, $validTimes, true)) {
            $this->timeSlot = $validTimes[0] ?? ($slots[0]['time'] ?? '11:30');
        }

        $this->selectedTableId = null;
        $this->syncFloor3D();
    }

    public function selectSlot(string $slot): void
    {
        $this->timeSlot = $slot;
        $this->selectedTableId = null;
        $this->resetErrorBag('selectedTableId');
        $this->syncFloor3D();
    }

    public function setGuestCount(int $count): void
    {
        $maxCap = max(1, (int) (DiningTable::query()->active()->max('capacity') ?: 4));
        $this->guestCount = max(1, min($maxCap, $count));
        $this->selectedTableId = null;
        $this->resetErrorBag('selectedTableId');
        $this->syncFloor3D();
    }

    public function applySuggestedSlot(string $date, string $slot): void
    {
        $this->reservationDate = $date;
        $this->timeSlot = $slot;
        $this->selectedTableId = null;
        $this->resetErrorBag(['selectedTableId', 'time_slot']);
        $this->syncFloor3D();
        $this->dispatch('notify', message: 'Slot reservasi diperbarui ke waktu terdekat yang tersedia.');
    }

    public function selectTable(int $tableId): void
    {
        $availability = app(ReservationService::class)->getAvailability(
            $this->reservationDate,
            $this->timeSlot,
            $this->guestCount
        );

        $table = collect($availability['tables'])->firstWhere('id', $tableId);

        if (! $table) {
            return;
        }

        if ($table['state'] === 'booked') {
            $this->dispatch('notify', message: $table['name'].' sudah terisi pada slot ini.');

            return;
        }

        if ($table['state'] === 'too_small') {
            $this->dispatch('notify', message: sprintf('%s berkapasitas maksimal %d tamu.', $table['name'], $table['capacity']));

            return;
        }

        $this->selectedTableId = $tableId;
        $this->resetErrorBag('selectedTableId');
        $this->syncFloor3D($availability);
    }

    public function submitReservation(): void
    {
        $this->validate([
            'reservationDate' => ['required', 'date', 'after_or_equal:today'],
            'timeSlot' => ['required', 'string'],
            'guestCount' => ['required', 'integer', 'min:1', 'max:20'],
            'selectedTableId' => ['required', 'integer', 'exists:tables,id'],
            'customer_name' => ['required', 'string', 'min:2', 'max:100'],
            'whatsapp_number' => ['required', 'string', 'regex:/^[0-9+\-\s]{9,18}$/'],
            'notes' => ['nullable', 'string', 'max:400'],
        ], [
            'selectedTableId.required' => 'Pilih satu meja yang tersedia dari denah restoran terlebih dahulu.',
            'customer_name.required' => 'Nama tamu wajib diisi.',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi untuk konfirmasi meja.',
            'whatsapp_number.regex' => 'Masukkan nomor WhatsApp yang valid (minimal 9 digit angka).',
        ]);

        $reservation = app(ReservationService::class)->createReservation([
            'reservation_date' => $this->reservationDate,
            'time_slot' => $this->timeSlot,
            'guest_count' => $this->guestCount,
            'table_id' => $this->selectedTableId,
            'customer_name' => $this->customer_name,
            'whatsapp_number' => $this->whatsapp_number,
            'notes' => $this->notes,
        ]);

        $this->completedReservationId = $reservation->id;
        $this->dispatch('notify', message: 'Reservasi '.$reservation->booking_code.' berhasil dikonfirmasi.');
    }

    public function startNewReservation(): void
    {
        $this->reset(['completedReservationId', 'selectedTableId', 'customer_name', 'whatsapp_number', 'notes']);
        $this->syncFloor3D();
    }

    private function syncFloor3D(?array $availability = null): void
    {
        $availability ??= app(ReservationService::class)->getAvailability(
            $this->reservationDate,
            $this->timeSlot,
            $this->guestCount
        );

        $this->dispatch('reservation-tables-updated', [
            'tables' => $availability['tables'],
            'selectedTableId' => $this->selectedTableId,
        ]);
    }

    public function render()
    {
        $service = app(ReservationService::class);
        $slots = $service->generateSlots($this->reservationDate);
        $availability = $service->getAvailability(
            $this->reservationDate,
            $this->timeSlot,
            $this->guestCount
        );

        // Pastikan pilihan meja tetap valid jika data berubah
        if ($this->selectedTableId !== null) {
            $chosen = collect($availability['tables'])->firstWhere('id', $this->selectedTableId);
            if (! $chosen || ! $chosen['selectable']) {
                $this->selectedTableId = null;
            }
        }

        $selectedTable = $this->selectedTableId
            ? collect($availability['tables'])->firstWhere('id', $this->selectedTableId)
            : null;

        $completedReservation = $this->completedReservationId
            ? Reservation::query()->with('table')->find($this->completedReservationId)
            : null;

        $whatsAppUrl = $completedReservation
            ? $service->buildWhatsAppUrl($completedReservation)
            : null;

        return view('livewire.table-reservation', [
            'slots' => $slots,
            'availability' => $availability,
            'selectedTable' => $selectedTable,
            'completedReservation' => $completedReservation,
            'whatsAppUrl' => $whatsAppUrl,
        ]);
    }
}
