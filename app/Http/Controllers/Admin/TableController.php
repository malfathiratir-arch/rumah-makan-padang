<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveTableRequest;
use App\Models\DiningTable;
use Illuminate\Http\RedirectResponse;

class TableController extends Controller
{
    public function store(SaveTableRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DiningTable::query()->create([
            'code' => strtoupper(trim($data['code'])),
            'name' => trim($data['name']),
            'capacity' => (int) $data['capacity'],
            'zone' => trim($data['zone']),
            'pos_x' => (float) $data['pos_x'],
            'pos_z' => (float) $data['pos_z'],
            'is_active' => $request->boolean('is_active', true),
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('admin.reservations.index', ['#kelola-meja'])
            ->with('status', 'Meja baru berhasil ditambahkan dan otomatis tampil pada denah 3D.');
    }

    public function update(SaveTableRequest $request, DiningTable $table): RedirectResponse
    {
        $data = $request->validated();

        $table->update([
            'code' => strtoupper(trim($data['code'])),
            'name' => trim($data['name']),
            'capacity' => (int) $data['capacity'],
            'zone' => trim($data['zone']),
            'pos_x' => (float) $data['pos_x'],
            'pos_z' => (float) $data['pos_z'],
            'is_active' => $request->boolean('is_active', true),
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('admin.reservations.index', ['#kelola-meja'])
            ->with('status', 'Data meja '.$table->code.' berhasil diperbarui.');
    }

    public function toggleActive(DiningTable $table): RedirectResponse
    {
        $table->update(['is_active' => ! $table->is_active]);

        return back()->with('status', sprintf(
            'Meja %s sekarang %s.',
            $table->code,
            $table->is_active ? 'Aktif' : 'Nonaktif (disembunyikan dari reservasi)'
        ));
    }

    public function destroy(DiningTable $table): RedirectResponse
    {
        $hasUpcoming = $table->reservations()
            ->occupying()
            ->whereDate('reservation_date', '>=', now()->toDateString())
            ->exists();

        if ($hasUpcoming) {
            return back()->with('error', 'Meja '.$table->code.' masih memiliki reservasi aktif mendatang. Nonaktifkan meja atau selesaikan reservasi terlebih dahulu.');
        }

        $code = $table->code;
        $table->delete();

        return back()->with('status', 'Meja '.$code.' telah dihapus.');
    }
}
