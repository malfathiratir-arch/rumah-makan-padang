<div>
    @if($completedReservation)
        <!-- Konfirmasi Reservasi -->
        <div class="max-w-2xl mx-auto card-luxury p-8 sm:p-10 space-y-8">
            <div class="space-y-2 border-b border-garis pb-6">
                <p class="eyebrow">Meja Terkonfirmasi</p>
                <h2 class="font-serif text-4xl text-kopi">Kami menantikan kehadiran Anda, {{ $completedReservation->customer_name }}.</h2>
                <p class="text-sm text-kopi-muted leading-relaxed">
                    Meja telah ditahan selama 1,5 jam sesuai jadwal di bawah. Mohon hadir 10 menit sebelum waktu reservasi.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 bg-gading border border-garis rounded-xl p-6 text-sm">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Kode Reservasi</p>
                    <p class="font-serif text-2xl font-semibold text-marun tabular-nums mt-1">{{ $completedReservation->booking_code }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Meja Terpilih</p>
                    <p class="text-kopi font-medium mt-1.5">{{ $completedReservation->table?->name }} ({{ $completedReservation->table?->code }})</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Tanggal</p>
                    <p class="text-kopi mt-1">{{ $completedReservation->reservation_date->locale('id')->translatedFormat('l, d F Y') }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Slot Waktu (1,5 Jam)</p>
                    <p class="text-kopi tabular-nums mt-1">{{ $completedReservation->slot_range }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Jumlah Tamu</p>
                    <p class="text-kopi tabular-nums mt-1">{{ $completedReservation->guest_count }} orang</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">WhatsApp</p>
                    <p class="text-kopi tabular-nums mt-1">{{ $completedReservation->whatsapp_number }}</p>
                </div>
                @if($completedReservation->notes)
                    <div class="sm:col-span-2 pt-3 border-t border-garis">
                        <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Catatan</p>
                        <p class="text-kopi-muted mt-1">{{ $completedReservation->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                @if($whatsAppUrl)
                    <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener" class="btn-primary flex-1">
                        Konfirmasi via WhatsApp
                    </a>
                @endif
                <button type="button" wire:click="startNewReservation" class="btn-outline flex-1 cursor-pointer">
                    Buat Reservasi Lain
                </button>
            </div>
        </div>
    @else
        <div class="space-y-10">
            <!-- Panel Filter Tanggal, Jumlah Tamu & Slot 1,5 Jam -->
            <section class="card-luxury p-6 sm:p-8 space-y-7">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                    <div class="md:col-span-4">
                        <label for="reservationDate" class="block eyebrow mb-2.5">
                            1. Pilih Tanggal
                        </label>
                        <input
                            id="reservationDate"
                            type="date"
                            wire:model.live="reservationDate"
                            min="{{ now()->toDateString() }}"
                            max="{{ now()->addDays(30)->toDateString() }}"
                            class="input-editorial tabular-nums"
                        >
                    </div>

                    <div class="md:col-span-4">
                        <label class="block eyebrow mb-2.5">
                            2. Jumlah Tamu
                        </label>
                        <div class="flex items-center border border-[#DDD2C3] rounded-lg bg-white">
                            <button
                                type="button"
                                wire:click="setGuestCount({{ max(1, $guestCount - 1) }})"
                                class="w-12 h-12 text-lg text-kopi-muted hover:text-marun transition-colors cursor-pointer"
                                aria-label="Kurangi jumlah tamu"
                            >−</button>
                            <div class="flex-1 text-center text-sm text-kopi tabular-nums">
                                <span class="font-serif text-2xl font-medium mr-1">{{ $guestCount }}</span> orang
                            </div>
                            <button
                                type="button"
                                wire:click="setGuestCount({{ min(max(6, $availability['max_capacity']), $guestCount + 1) }})"
                                class="w-12 h-12 text-lg text-kopi-muted hover:text-marun transition-colors cursor-pointer"
                                aria-label="Tambah jumlah tamu"
                            >+</button>
                        </div>
                    </div>

                    <div class="md:col-span-4 text-xs text-kopi-muted leading-relaxed md:pb-1">
                        Setiap sesi reservasi berdurasi <span class="text-kopi font-medium">1,5 jam</span>. Kapasitas terbesar per meja saat ini <span class="text-marun font-semibold tabular-nums">{{ $availability['max_capacity'] }} tamu</span>.
                    </div>
                </div>

                <!-- Pilihan Slot per 1,5 Jam -->
                <div class="space-y-3 pt-5 border-t border-garis">
                    <p class="eyebrow">
                        3. Pilih Jam Kedatangan (Slot 1,5 Jam)
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2.5">
                        @foreach($slots as $slot)
                            @php $activeSlot = $timeSlot === $slot['time']; @endphp
                            <button
                                type="button"
                                wire:key="slot-{{ $slot['time'] }}"
                                wire:click="selectSlot('{{ $slot['time'] }}')"
                                @disabled($slot['is_past'])
                                class="px-3 py-3 rounded-lg border text-center transition-editorial tabular-nums {{ $slot['is_past'] ? 'bg-[#F2EFEA] border-garis text-kopi-dim/55 cursor-not-allowed line-through' : ($activeSlot ? 'bg-marun border-marun text-gading cursor-pointer shadow-sm' : 'bg-gading border-garis text-kopi hover:border-champagne cursor-pointer') }}"
                            >
                                <span class="block text-sm font-medium">{{ $slot['time'] }}</span>
                                <span class="block text-[10px] mt-0.5 {{ $activeSlot ? 'text-gading/80' : 'text-kopi-dim' }}">s.d. {{ $slot['end_time'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Alert Saat Semua Meja Penuh + Rekomendasi Slot Terdekat -->
            @if($availability['all_full'])
                <div class="rounded-xl bg-krem border border-champagne/60 p-6 sm:p-7 space-y-4">
                    @if($availability['exceeds_max_capacity'])
                        <p class="font-serif text-2xl text-kopi">
                            Jumlah tamu melebihi kapasitas satu meja (maks. {{ $availability['max_capacity'] }} orang).
                        </p>
                        <p class="text-sm text-kopi-muted">
                            Untuk rombongan besar atau penggabungan meja, silakan hubungi kami langsung melalui WhatsApp agar kami menyiapkan ruang khusus.
                        </p>
                        <a href="https://wa.me/{{ $settingsService->whatsappNumber() }}" target="_blank" rel="noopener" class="btn-outline text-xs">
                            Hubungi via WhatsApp
                        </a>
                    @else
                        <div>
                            <p class="eyebrow text-marun">Slot Penuh</p>
                            <h3 class="font-serif text-2xl text-kopi mt-1">
                                Semua meja untuk {{ $guestCount }} tamu pada pukul {{ $timeSlot }} WIB sudah terisi.
                            </h3>
                            <p class="text-sm text-kopi-muted mt-1">
                                Pilih salah satu slot terdekat berikut yang masih memiliki meja tersedia:
                            </p>
                        </div>
                        @if(count($availability['nearest_slots']) > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                                @foreach($availability['nearest_slots'] as $sug)
                                    <button
                                        type="button"
                                        wire:click="applySuggestedSlot('{{ $sug['date'] }}', '{{ $sug['time_slot'] }}')"
                                        class="text-left p-4 rounded-xl bg-white border border-champagne/55 hover:border-marun transition-editorial cursor-pointer shadow-xs"
                                    >
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-champagne-dark">{{ $sug['date_label'] }}</p>
                                        <p class="font-serif text-xl font-medium text-kopi tabular-nums mt-1">{{ $sug['slot_label'] }}</p>
                                        <p class="text-xs text-marun mt-1 tabular-nums">{{ $sug['available_tables'] }} meja tersedia</p>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            @endif

            <!-- Denah 2D Atas Bersih & Terang (Kiri 7 kolom) + Form Data Tamu (Kanan 5 kolom) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 space-y-6">
                    <div class="card-luxury overflow-hidden">
                        <div class="px-6 py-4 border-b border-garis bg-white flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="eyebrow">Denah Ruang Makan (Tampak Atas)</p>
                                <p class="text-xs text-kopi-muted mt-0.5">Klik meja yang tersedia untuk memilih posisi duduk Anda.</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-4 text-[11px] text-kopi-muted">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-xs bg-white border border-champagne"></span> Tersedia
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-xs bg-marun border border-marun"></span> Dipilih
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-xs bg-[#E6E0D8] border border-[#CCC3B8]"></span> Terisi / Tidak Muat
                                </span>
                            </div>
                        </div>

                        <!-- Denah Arsitektural 2D Atas Terang & Dinamis dari Database -->
                        <div class="relative bg-[#FAF7F2] p-6 sm:p-8">
                            <div class="relative rounded-xl border border-champagne/40 bg-white/75 min-h-[400px] sm:min-h-[440px] flex flex-col justify-between p-5 sm:p-7 overflow-hidden">
                                <!-- Garis kisi lantai tipis (blueprint halus) -->
                                <div class="pointer-events-none absolute inset-0 opacity-[0.35]" style="background-image: radial-gradient(#C8B89E 0.75px, transparent 0.75px); background-size: 22px 22px;"></div>

                                <!-- Bagian Atas: Etalase Kuali -->
                                <div class="relative z-10 flex flex-col items-center gap-2 pb-4 border-b border-dashed border-champagne/45">
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.28em] text-champagne-dark">
                                        Etalase Kuali &amp; Dapur Kapau
                                    </span>
                                    <div class="flex items-center gap-3">
                                        @for($pot = 0; $pot < 4; $pot++)
                                            <span class="w-6 h-6 rounded-full border border-champagne/65 bg-krem/80 inline-block"></span>
                                        @endfor
                                    </div>
                                </div>

                                <!-- Label Jendela Kiri -->
                                <div class="hidden sm:flex pointer-events-none absolute left-2 top-1/2 -translate-y-1/2 -rotate-90 origin-center text-[9px] font-semibold uppercase tracking-[0.3em] text-kopi-dim">
                                    Jendela Taman
                                </div>

                                <!-- Area Meja Spasial 2D Dinamis: Grid rapi di mobile (<sm), posisi koordinat arsitektural di tablet/desktop (sm+) -->
                                <div class="relative z-10 flex-1 my-5 grid grid-cols-2 gap-x-4 gap-y-6 place-items-center sm:block sm:min-h-[270px]">
                                    @foreach($availability['tables'] as $tbl)
                                        @php
                                            $isChosen = $selectedTableId === $tbl['id'];
                                            $leftPct = max(20, min(80, 50 + (($tbl['pos_x'] ?? 0) / 4.2) * 32));
                                            $topPct = max(20, min(80, 50 + (($tbl['pos_z'] ?? 0) / 3.0) * 32));
                                            $cap = (int) $tbl['capacity'];
                                            $boxSize = $cap <= 2 ? 'w-full sm:w-28' : ($cap <= 4 ? 'w-full sm:w-36' : 'w-full sm:w-44');
                                        @endphp
                                        <div
                                            wire:key="plan2d-{{ $tbl['id'] }}"
                                            style="--tbl-left: {{ number_format($leftPct, 1) }}%; --tbl-top: {{ number_format($topPct, 1) }}%;"
                                            class="w-full max-w-[148px] sm:max-w-none sm:w-auto sm:absolute sm:left-[var(--tbl-left)] sm:top-[var(--tbl-top)] sm:-translate-x-1/2 sm:-translate-y-1/2"
                                        >
                                            <!-- Kursi atas (untuk meja >= 4 tamu) -->
                                            @if($cap >= 4)
                                                <div class="flex justify-center gap-3 sm:gap-4 mb-1">
                                                    @for($c = 0; $c < min(3, (int) ceil($cap / 2)); $c++)
                                                        <span class="w-4 sm:w-5 h-1.5 rounded-t-full {{ $isChosen ? 'bg-marun/75' : ($tbl['selectable'] ? 'bg-champagne/65' : 'bg-[#D5CEC5]') }}"></span>
                                                    @endfor
                                                </div>
                                            @endif

                                            <div class="flex items-center justify-center gap-1">
                                                @if($cap <= 2)
                                                    <span class="w-1.5 h-5 rounded-l-full shrink-0 {{ $isChosen ? 'bg-marun/75' : ($tbl['selectable'] ? 'bg-champagne/65' : 'bg-[#D5CEC5]') }}"></span>
                                                @endif

                                                <button
                                                    type="button"
                                                    wire:click="selectTable({{ $tbl['id'] }})"
                                                    @disabled(! $tbl['selectable'])
                                                    title="{{ $tbl['code'] }} — {{ $tbl['name'] }} ({{ $tbl['capacity'] }} tamu)"
                                                    class="{{ $boxSize }} py-3 px-2 rounded-xl border text-center transition-all duration-300 {{ ! $tbl['selectable'] ? 'bg-[#EAE4DC] border-[#D6CEC3] text-kopi-dim cursor-not-allowed' : ($isChosen ? 'bg-marun border-marun text-gading shadow-md sm:scale-[1.03] cursor-pointer' : 'bg-white border-champagne/70 text-kopi hover:border-marun hover:shadow-md sm:hover:-translate-y-0.5 cursor-pointer') }}"
                                                >
                                                    <span class="block font-serif text-lg sm:text-xl font-semibold leading-none">{{ $tbl['code'] }}</span>
                                                    <span class="block text-[10px] uppercase tracking-[0.14em] mt-1 {{ $isChosen ? 'text-gading/85' : ($tbl['selectable'] ? 'text-champagne-dark' : 'text-kopi-dim') }}">
                                                        @if($tbl['state'] === 'booked')
                                                            Terisi
                                                        @elseif($tbl['state'] === 'too_small')
                                                            Maks. {{ $tbl['capacity'] }}
                                                        @else
                                                            {{ $tbl['capacity'] }} Tamu
                                                        @endif
                                                    </span>
                                                </button>

                                                @if($cap <= 2)
                                                    <span class="w-1.5 h-5 rounded-r-full shrink-0 {{ $isChosen ? 'bg-marun/75' : ($tbl['selectable'] ? 'bg-champagne/65' : 'bg-[#D5CEC5]') }}"></span>
                                                @endif
                                            </div>

                                            <!-- Kursi bawah (untuk meja >= 4 tamu) -->
                                            @if($cap >= 4)
                                                <div class="flex justify-center gap-3 sm:gap-4 mt-1">
                                                    @for($c = 0; $c < min(3, (int) floor($cap / 2)); $c++)
                                                        <span class="w-4 sm:w-5 h-1.5 rounded-b-full {{ $isChosen ? 'bg-marun/75' : ($tbl['selectable'] ? 'bg-champagne/65' : 'bg-[#D5CEC5]') }}"></span>
                                                    @endfor
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Bagian Bawah: Pintu Masuk -->
                                <div class="relative z-10 text-center pt-3 border-t border-dashed border-garis">
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.28em] text-kopi-dim">
                                        Pintu Masuk Utama
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Kartu Meja Ringkas -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <p class="text-xs uppercase tracking-[0.2em] text-kopi-dim">
                                Daftar Meja ({{ $availability['available_count'] }} dari {{ count($availability['tables']) }} tersedia)
                            </p>
                            <span class="text-xs text-kopi-dim tabular-nums">Slot {{ $timeSlot }} WIB</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            @foreach($availability['tables'] as $tbl)
                                @php $isChosen = $selectedTableId === $tbl['id']; @endphp
                                <button
                                    type="button"
                                    wire:key="table-card-{{ $tbl['id'] }}"
                                    wire:click="selectTable({{ $tbl['id'] }})"
                                    @disabled(! $tbl['selectable'])
                                    class="text-left p-4 rounded-xl border transition-editorial {{ ! $tbl['selectable'] ? 'bg-[#F1ECE4] border-garis opacity-60 cursor-not-allowed' : ($isChosen ? 'bg-krem border-marun shadow-xs cursor-pointer' : 'bg-white border-garis hover:border-champagne cursor-pointer') }}"
                                >
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="font-serif text-xl font-medium {{ $tbl['selectable'] ? 'text-kopi' : 'text-kopi-dim' }}">
                                            {{ $tbl['code'] }} — {{ $tbl['name'] }}
                                        </span>
                                        @if($tbl['state'] === 'booked')
                                            <span class="px-2 py-0.5 rounded bg-[#E3DCD2] text-[10px] uppercase tracking-[0.16em] text-kopi-dim">
                                                Terisi
                                            </span>
                                        @elseif($tbl['state'] === 'too_small')
                                            <span class="px-2 py-0.5 rounded bg-[#E3DCD2] text-[10px] uppercase tracking-[0.16em] text-kopi-dim">
                                                Maks. {{ $tbl['capacity'] }}
                                            </span>
                                        @elseif($isChosen)
                                            <span class="px-2 py-0.5 rounded bg-marun text-[10px] uppercase tracking-[0.16em] text-gading">
                                                Dipilih
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded bg-krem border border-champagne/40 text-[10px] uppercase tracking-[0.16em] text-champagne-dark">
                                                Tersedia
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-kopi-muted mt-1.5 tabular-nums">
                                        Kapasitas {{ $tbl['capacity'] }} orang · {{ $tbl['zone'] }}
                                    </p>
                                    @if($tbl['notes'])
                                        <p class="text-xs text-kopi-dim mt-1">{{ $tbl['notes'] }}</p>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Form Konfirmasi Reservasi (Kanan 5 kolom) -->
                <div class="lg:col-span-5">
                    <form wire:submit="submitReservation" class="card-luxury p-6 sm:p-8 space-y-6 lg:sticky lg:top-28">
                        <div>
                            <p class="eyebrow">Detail Reservasi</p>
                            <h2 class="font-serif text-3xl text-kopi mt-1">Konfirmasi Meja Anda</h2>
                        </div>

                        <div class="bg-gading border border-garis rounded-xl p-4 space-y-2 text-xs">
                            <div class="flex justify-between">
                                <span class="text-kopi-dim">Tanggal</span>
                                <span class="text-kopi font-medium">{{ \Carbon\Carbon::parse($reservationDate)->locale('id')->translatedFormat('d M Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-kopi-dim">Jam (1,5 Jam)</span>
                                <span class="text-kopi font-medium tabular-nums">{{ $timeSlot }} WIB</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-kopi-dim">Tamu</span>
                                <span class="text-kopi font-medium tabular-nums">{{ $guestCount }} orang</span>
                            </div>
                            <div class="flex justify-between pt-2 border-t border-garis">
                                <span class="text-kopi-dim">Meja Terpilih</span>
                                @if($selectedTable)
                                    <span class="text-marun font-semibold">{{ $selectedTable['code'] }} · {{ $selectedTable['name'] }}</span>
                                @else
                                    <span class="text-kopi-dim italic">Belum dipilih dari denah</span>
                                @endif
                            </div>
                        </div>

                        @error('selectedTableId') <p class="text-xs text-marun">{{ $message }}</p> @enderror
                        @error('time_slot') <p class="text-xs text-marun">{{ $message }}</p> @enderror

                        <div class="space-y-4">
                            <div>
                                <label for="rsv_name" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">
                                    Nama Tamu <span class="text-marun">*</span>
                                </label>
                                <input id="rsv_name" type="text" wire:model="customer_name" placeholder="Nama atas reservasi" class="input-editorial">
                                @error('customer_name') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="rsv_wa" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">
                                    Nomor WhatsApp <span class="text-marun">*</span>
                                </label>
                                <input id="rsv_wa" type="tel" wire:model="whatsapp_number" placeholder="0812xxxxxxxx" class="input-editorial tabular-nums">
                                @error('whatsapp_number') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="rsv_notes" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">
                                    Catatan Khusus (Opsional)
                                </label>
                                <textarea id="rsv_notes" rows="2" wire:model="notes" placeholder="Misalnya: kursi bayi, jamuan ulang tahun, atau permintaan lauk tertentu..." class="input-editorial"></textarea>
                                @error('notes') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            @disabled($availability['all_full'])
                            class="btn-primary w-full cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span wire:loading.remove wire:target="submitReservation">Konfirmasi Reservasi Meja</span>
                            <span wire:loading wire:target="submitReservation">Memeriksa &amp; Menyimpan...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
