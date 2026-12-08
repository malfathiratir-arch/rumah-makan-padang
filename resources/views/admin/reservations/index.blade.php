<x-layouts.admin title="Reservasi & Kelola Meja">
    <section class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-6 border-b border-garis">
            <div>
                <p class="eyebrow">Jadwal Tamu</p>
                <h2 class="font-serif text-3xl text-kopi mt-1">Daftar Reservasi Meja</h2>
            </div>

            <form method="GET" action="{{ route('admin.reservations.index') }}" class="flex flex-wrap items-center gap-2.5">
                <input type="date" name="date" value="{{ $dateFilter }}" class="input-editorial w-auto py-2 text-xs tabular-nums">
                <select name="status" class="input-editorial w-auto py-2 text-xs">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Reservation::STATUSES as $code => $label)
                        <option value="{{ $code }}" @selected(request('status') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-outline py-2 px-5 text-xs cursor-pointer">Saring</button>
                @if($dateFilter !== '' || request()->filled('status'))
                    <a href="{{ route('admin.reservations.index') }}" class="text-xs uppercase tracking-[0.16em] text-kopi-dim hover:text-marun ml-1">Reset</a>
                @endif
            </form>
        </div>

        <div class="panel-editorial overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-garis bg-gading/80 text-[10px] uppercase tracking-[0.22em] text-kopi-dim">
                    <tr>
                        <th class="px-5 py-3.5 font-medium">Kode</th>
                        <th class="px-5 py-3.5 font-medium">Jadwal (1,5 Jam)</th>
                        <th class="px-5 py-3.5 font-medium">Meja &amp; Tamu</th>
                        <th class="px-5 py-3.5 font-medium">Tamu</th>
                        <th class="px-5 py-3.5 font-medium">Catatan</th>
                        <th class="px-5 py-3.5 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis">
                    @forelse($reservations as $rsv)
                        <tr class="hover:bg-gading/60 transition-colors">
                            <td class="px-5 py-4 whitespace-nowrap text-marun font-medium tabular-nums">{{ $rsv->booking_code }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <p class="text-kopi">{{ $rsv->reservation_date->locale('id')->translatedFormat('d M Y') }}</p>
                                <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $rsv->slot_range }}</p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <p class="text-kopi font-medium">{{ $rsv->table?->code }} &middot; {{ $rsv->table?->name }}</p>
                                <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $rsv->guest_count }} orang</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="text-kopi">{{ $rsv->customer_name }}</p>
                                <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $rsv->whatsapp_number }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-kopi-muted max-w-xs">{{ $rsv->notes ?: '—' }}</td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('admin.reservations.status', $rsv) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" class="bg-gading border border-garis focus:border-kopi text-xs text-kopi px-3 py-1.5">
                                        @foreach(\App\Models\Reservation::STATUSES as $code => $label)
                                            <option value="{{ $code }}" @selected($rsv->status === $code)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-kopi-dim">Belum ada data reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($reservations->hasPages())
            <div>{{ $reservations->links() }}</div>
        @endif
    </section>

    <section id="kelola-meja" class="pt-10 border-t border-garis space-y-6" x-data="{ editingId: null }">
        <div>
            <p class="eyebrow">Denah Ruang Makan</p>
            <h2 class="font-serif text-3xl text-kopi mt-1">Kelola Jumlah &amp; Kapasitas Meja</h2>
            <p class="text-sm text-kopi-muted mt-1.5">
                Setiap perubahan jumlah, kapasitas, status aktif, atau koordinat meja otomatis tercermin pada denah 2D di halaman reservasi.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 panel-editorial divide-y divide-garis">
                @foreach($tables as $table)
                    <div class="p-6 space-y-4">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-3">
                                    <span class="font-serif text-2xl text-kopi">{{ $table->code }} &mdash; {{ $table->name }}</span>
                                    <span class="px-2.5 py-0.5 text-[10px] uppercase tracking-[0.18em] border {{ $table->is_active ? 'border-champagne/70 bg-gading text-kopi' : 'border-garis bg-krem text-kopi-dim' }}">
                                        {{ $table->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <p class="text-xs text-kopi-muted mt-1.5 tabular-nums">
                                    Kapasitas {{ $table->capacity }} tamu &middot; Area {{ $table->zone }} &middot; Koordinat (X: {{ $table->pos_x }}, Z: {{ $table->pos_z }})
                                </p>
                                @if($table->notes)
                                    <p class="text-xs text-kopi-dim mt-1">{{ $table->notes }}</p>
                                @endif
                            </div>

                            <div class="flex items-center gap-3 text-xs">
                                <button type="button" x-on:click="editingId = editingId === {{ $table->id }} ? null : {{ $table->id }}" class="px-3 py-1.5 border border-garis-kuat text-kopi hover:border-kopi cursor-pointer transition-colors">
                                    Ubah
                                </button>
                                <form method="POST" action="{{ route('admin.tables.toggle', $table) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 border border-garis text-kopi-muted hover:border-kopi hover:text-kopi cursor-pointer transition-colors">
                                        {{ $table->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.tables.destroy', $table) }}" onsubmit="return confirm('Hapus meja {{ $table->code }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1.5 text-kopi-dim hover:text-marun cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <form x-show="editingId === {{ $table->id }}" x-cloak method="POST" action="{{ route('admin.tables.update', $table) }}" class="pt-5 border-t border-garis grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Kode</label>
                                <input type="text" name="code" value="{{ $table->code }}" required class="input-editorial py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Nama Meja</label>
                                <input type="text" name="name" value="{{ $table->name }}" required class="input-editorial py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Kapasitas (Orang)</label>
                                <input type="number" name="capacity" min="1" max="20" value="{{ $table->capacity }}" required class="input-editorial py-2 text-xs tabular-nums">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Zona / Area</label>
                                <input type="text" name="zone" value="{{ $table->zone }}" required class="input-editorial py-2 text-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Posisi X (-3.8 s.d. 3.8)</label>
                                <input type="number" step="0.1" name="pos_x" value="{{ $table->pos_x }}" required class="input-editorial py-2 text-xs tabular-nums">
                            </div>
                            <div>
                                <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Posisi Z (-2.0 s.d. 2.8)</label>
                                <input type="number" step="0.1" name="pos_z" value="{{ $table->pos_z }}" required class="input-editorial py-2 text-xs tabular-nums">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Keterangan Singkat</label>
                                <input type="text" name="notes" value="{{ $table->notes }}" class="input-editorial py-2 text-xs">
                            </div>
                            <input type="hidden" name="is_active" value="{{ $table->is_active ? 1 : 0 }}">
                            <div class="sm:col-span-2 flex justify-end gap-2.5 pt-2">
                                <button type="button" x-on:click="editingId = null" class="btn-outline py-2 px-4 text-xs cursor-pointer">Batal</button>
                                <button type="submit" class="btn-ink py-2 px-5 text-xs cursor-pointer">Simpan Meja</button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>

            <form method="POST" action="{{ route('admin.tables.store') }}" class="lg:col-span-5 panel-editorial p-6 sm:p-7 space-y-5">
                @csrf
                <div class="border-b border-garis pb-4">
                    <p class="eyebrow">Tambah Kapasitas</p>
                    <h3 class="font-serif text-2xl text-kopi mt-1">Meja Baru</h3>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="new_code" class="block text-[11px] uppercase tracking-[0.18em] text-kopi-dim mb-1.5">Kode *</label>
                        <input id="new_code" type="text" name="code" value="{{ old('code', 'M-0'.($tables->count() + 1)) }}" required class="input-editorial py-2 text-sm">
                    </div>
                    <div>
                        <label for="new_capacity" class="block text-[11px] uppercase tracking-[0.18em] text-kopi-dim mb-1.5">Kapasitas *</label>
                        <input id="new_capacity" type="number" name="capacity" min="1" max="20" value="{{ old('capacity', 4) }}" required class="input-editorial py-2 text-sm tabular-nums">
                    </div>
                </div>

                <div>
                    <label for="new_name" class="block text-[11px] uppercase tracking-[0.18em] text-kopi-dim mb-1.5">Nama Meja *</label>
                    <input id="new_name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Meja Marapi" required class="input-editorial py-2 text-sm">
                </div>

                <div>
                    <label for="new_zone" class="block text-[11px] uppercase tracking-[0.18em] text-kopi-dim mb-1.5">Zona / Area *</label>
                    <input id="new_zone" type="text" name="zone" value="{{ old('zone', 'Ruang Utama') }}" required class="input-editorial py-2 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="new_pos_x" class="block text-[11px] uppercase tracking-[0.18em] text-kopi-dim mb-1.5">Koordinat X</label>
                        <input id="new_pos_x" type="number" step="0.1" name="pos_x" value="{{ old('pos_x', 0.0) }}" required class="input-editorial py-2 text-sm tabular-nums">
                    </div>
                    <div>
                        <label for="new_pos_z" class="block text-[11px] uppercase tracking-[0.18em] text-kopi-dim mb-1.5">Koordinat Z</label>
                        <input id="new_pos_z" type="number" step="0.1" name="pos_z" value="{{ old('pos_z', 0.1) }}" required class="input-editorial py-2 text-sm tabular-nums">
                    </div>
                </div>
                <p class="text-[11px] text-kopi-dim leading-relaxed">
                    Panduan denah: X dari -3.8 (kiri/jendela) ke 3.8 (kanan); Z dari -2.0 (dekat etalase) ke 2.8 (depan).
                </p>

                <div>
                    <label for="new_notes" class="block text-[11px] uppercase tracking-[0.18em] text-kopi-dim mb-1.5">Catatan (Opsional)</label>
                    <input id="new_notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Posisi atau suasana meja" class="input-editorial py-2 text-sm">
                </div>

                <label class="inline-flex items-center gap-2.5 text-xs text-kopi cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="accent-kopi">
                    <span>Langsung aktifkan untuk reservasi</span>
                </label>

                <button type="submit" class="btn-ink w-full py-2.5 text-xs cursor-pointer">+ Tambahkan ke Denah</button>
            </form>
        </div>
    </section>
</x-layouts.admin>
