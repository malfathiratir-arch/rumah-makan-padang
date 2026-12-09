<div>
    @if($completedReservation)
        <div class="max-w-2xl mx-auto panel-editorial p-8 sm:p-12 space-y-8">
            <div class="space-y-2 border-b border-garis pb-6">
                <p class="eyebrow">Reservasi Terkonfirmasi</p>
                <h2 class="font-serif text-4xl text-kopi">Kami menantikan kehadiran Anda, {{ $completedReservation->customer_name }}.</h2>
                <p class="text-sm text-kopi-muted leading-relaxed">
                    Meja telah ditahan selama 1,5 jam sesuai jadwal berikut. Mohon hadir 10 menit sebelum waktu reservasi.
                </p>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-8 text-sm border-b border-garis pb-6">
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Kode Reservasi</dt>
                    <dd class="font-serif text-2xl text-marun tabular-nums mt-1">{{ $completedReservation->booking_code }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Meja</dt>
                    <dd class="text-kopi mt-1.5">{{ $completedReservation->table?->name }} ({{ $completedReservation->table?->code }})</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Tanggal</dt>
                    <dd class="text-kopi mt-1">{{ $completedReservation->reservation_date->locale('id')->translatedFormat('l, d F Y') }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Waktu (1,5 Jam)</dt>
                    <dd class="text-kopi tabular-nums mt-1">{{ $completedReservation->slot_range }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Jumlah Tamu</dt>
                    <dd class="text-kopi tabular-nums mt-1">{{ $completedReservation->guest_count }} orang</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">WhatsApp</dt>
                    <dd class="text-kopi tabular-nums mt-1">{{ $completedReservation->whatsapp_number }}</dd>
                </div>
                @if($completedReservation->notes)
                    <div class="sm:col-span-2">
                        <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Catatan</dt>
                        <dd class="text-kopi-muted mt-1">{{ $completedReservation->notes }}</dd>
                    </div>
                @endif
            </dl>

            <div class="flex flex-col sm:flex-row gap-3">
                @if($whatsAppUrl)
                    <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener" class="btn-primary flex-1">Konfirmasi via WhatsApp</a>
                @endif
                <button type="button" wire:click="startNewReservation" class="btn-outline flex-1 cursor-pointer">Buat Reservasi Lain</button>
            </div>
        </div>
    @else
        <div class="space-y-12">
            <!-- Filter Jadwal Ringkas & Arsitektural -->
            <section class="panel-editorial p-6 sm:p-8 space-y-7">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
                    <div class="md:col-span-4">
                        <label for="reservationDate" class="block text-[11px] uppercase tracking-[0.22em] text-kopi-dim mb-2">Tanggal</label>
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
                        <label class="block text-[11px] uppercase tracking-[0.22em] text-kopi-dim mb-2">Jumlah Tamu</label>
                        <div class="flex items-center border border-[#D4C9B8] bg-kertas">
                            <button
                                type="button"
                                wire:click="setGuestCount({{ max(1, $guestCount - 1) }})"
                                @disabled($guestCount <= 1)
                                class="w-12 h-12 text-lg text-kopi-muted hover:text-kopi disabled:opacity-35 disabled:cursor-not-allowed cursor-pointer"
                                aria-label="Kurangi jumlah tamu"
                            >−</button>
                            <div class="flex-1 text-center text-sm text-kopi tabular-nums">
                                <span class="font-serif text-2xl mr-1">{{ $guestCount }}</span> orang
                            </div>
                            <button
                                type="button"
                                wire:click="setGuestCount({{ min(max(1, $availability['max_capacity']), $guestCount + 1) }})"
                                @disabled($guestCount >= max(1, $availability['max_capacity']))
                                class="w-12 h-12 text-lg text-kopi-muted hover:text-kopi disabled:opacity-35 disabled:cursor-not-allowed cursor-pointer"
                                aria-label="Tambah jumlah tamu"
                            >+</button>
                        </div>
                    </div>

                    <div class="md:col-span-4 text-xs text-kopi-muted leading-relaxed md:pb-1">
                        Durasi per sesi <span class="text-kopi">1,5 jam</span>. Setiap meja tersedia <span class="text-kopi tabular-nums">{{ $availability['max_capacity'] }} kursi</span> (maks. {{ $availability['max_capacity'] }} tamu per meja).
                    </div>
                </div>

                <div class="space-y-3 pt-6 border-t border-garis">
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Jam Kedatangan (Slot 1,5 Jam)</p>
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2">
                        @foreach($slots as $slot)
                            @php $activeSlot = $timeSlot === $slot['time']; @endphp
                            <button
                                type="button"
                                wire:key="slot-{{ $slot['time'] }}"
                                wire:click="selectSlot('{{ $slot['time'] }}')"
                                @disabled($slot['is_past'])
                                class="px-3 py-2.5 border text-center transition-colors tabular-nums {{ $slot['is_past'] ? 'bg-gading border-garis text-kopi-dim/45 cursor-not-allowed line-through' : ($activeSlot ? 'bg-kopi border-kopi text-gading cursor-pointer' : 'bg-kertas border-garis text-kopi hover:border-kopi cursor-pointer') }}"
                            >
                                <span class="block text-sm">{{ $slot['time'] }}</span>
                                <span class="block text-[10px] mt-0.5 {{ $activeSlot ? 'text-gading/70' : 'text-kopi-dim' }}">s.d. {{ $slot['end_time'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- Alert Slot Penuh + Saran Slot Terdekat -->
            @if($availability['all_full'])
                <div class="border border-marun/35 bg-krem p-6 sm:p-7 space-y-4">
                    @if($availability['exceeds_max_capacity'])
                        <p class="font-serif text-2xl text-kopi">
                            Jumlah tamu melebihi kapasitas satu meja (maks. {{ $availability['max_capacity'] }} orang).
                        </p>
                        <p class="text-sm text-kopi-muted">
                            Untuk penggabungan meja atau rombongan besar, silakan hubungi kami melalui WhatsApp.
                        </p>
                        <a href="https://wa.me/{{ $settingsService->whatsappNumber() }}" target="_blank" rel="noopener" class="link-editorial">
                            Hubungi via WhatsApp
                        </a>
                    @else
                        <div>
                            <p class="text-[10px] uppercase tracking-[0.24em] text-marun">Slot Penuh</p>
                            <h3 class="font-serif text-2xl text-kopi mt-1">
                                Semua meja untuk {{ $guestCount }} tamu pada pukul {{ $timeSlot }} WIB sudah terisi.
                            </h3>
                            <p class="text-sm text-kopi-muted mt-1">Slot terdekat yang masih tersedia:</p>
                        </div>
                        @if(count($availability['nearest_slots']) > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-1">
                                @foreach($availability['nearest_slots'] as $sug)
                                    <button
                                        type="button"
                                        wire:click="applySuggestedSlot('{{ $sug['date'] }}', '{{ $sug['time_slot'] }}')"
                                        class="text-left p-4 bg-kertas border border-garis-kuat hover:border-kopi transition-colors cursor-pointer"
                                    >
                                        <p class="text-[10px] uppercase tracking-[0.18em] text-kopi-dim">{{ $sug['date_label'] }}</p>
                                        <p class="font-serif text-xl text-kopi tabular-nums mt-1">{{ $sug['slot_label'] }}</p>
                                        <p class="text-xs text-marun mt-1 tabular-nums">{{ $sug['available_tables'] }} meja tersedia</p>
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            @endif

            <!-- Denah Ruang Makan 2D Arsitektural (Kiri 7 Kolom) + Form (Kanan 5 Kolom) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                <div class="lg:col-span-7 space-y-7">
                    <div class="panel-editorial">
                        <div class="px-6 py-4 border-b border-garis flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[11px] uppercase tracking-[0.22em] text-kopi">Denah Ruang Makan (Tampak Atas)</p>
                            <div class="flex flex-wrap items-center gap-4 text-[11px] text-kopi-muted">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 bg-kertas border border-kopi"></span> Tersedia
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 bg-marun border border-marun"></span> Dipilih
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 bg-krem border border-garis-kuat"></span> Terisi / Tidak Muat
                                </span>
                            </div>
                        </div>

                        <div class="p-6 sm:p-8 bg-gading">
                            <div class="relative border border-garis-kuat bg-kertas min-h-[380px] sm:min-h-[430px] flex flex-col justify-between p-5 sm:p-7">
                                <!-- Etalase Kuali -->
                                <div class="flex flex-col items-center gap-2 pb-4 border-b border-garis">
                                    <span class="text-[9px] uppercase tracking-[0.28em] text-kopi-dim">Etalase Kuali &amp; Dapur</span>
                                    <div class="flex items-center gap-3">
                                        @for($pot = 0; $pot < 4; $pot++)
                                            <span class="w-5 h-5 rounded-full border border-champagne/70 bg-gading inline-block"></span>
                                        @endfor
                                    </div>
                                </div>

                                <div class="hidden sm:flex pointer-events-none absolute left-2 top-1/2 -translate-y-1/2 -rotate-90 text-[9px] uppercase tracking-[0.3em] text-kopi-dim">
                                    Jendela Taman
                                </div>

                                <!-- Meja 2D: Grid 2 kolom rapi di mobile, posisi koordinat arsitektur di sm+ -->
                                <div class="relative flex-1 my-5 grid grid-cols-2 gap-x-4 gap-y-6 place-items-center sm:block sm:min-h-[265px]">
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
                                            class="w-full max-w-[146px] sm:max-w-none sm:w-auto sm:absolute sm:left-[var(--tbl-left)] sm:top-[var(--tbl-top)] sm:-translate-x-1/2 sm:-translate-y-1/2"
                                        >
                                            @if($cap >= 4)
                                                <div class="flex justify-center gap-3 sm:gap-4 mb-1">
                                                    @for($c = 0; $c < min(3, (int) ceil($cap / 2)); $c++)
                                                        <span class="w-4 sm:w-5 h-1 {{ $isChosen ? 'bg-marun' : ($tbl['selectable'] ? 'bg-champagne' : 'bg-garis-kuat') }}"></span>
                                                    @endfor
                                                </div>
                                            @endif

                                            <div class="flex items-center justify-center gap-1">
                                                @if($cap <= 2)
                                                    <span class="w-1 h-5 shrink-0 {{ $isChosen ? 'bg-marun' : ($tbl['selectable'] ? 'bg-champagne' : 'bg-garis-kuat') }}"></span>
                                                @endif

                                                <button
                                                    type="button"
                                                    wire:click="selectTable({{ $tbl['id'] }})"
                                                    @disabled(! $tbl['selectable'])
                                                    title="{{ $tbl['code'] }} — {{ $tbl['name'] }} ({{ $tbl['capacity'] }} tamu)"
                                                    class="{{ $boxSize }} py-3 px-2 border text-center transition-colors {{ ! $tbl['selectable'] ? 'bg-krem border-garis text-kopi-dim/75 cursor-not-allowed' : ($isChosen ? 'bg-marun border-marun text-gading cursor-pointer' : 'bg-kertas border-kopi/65 text-kopi hover:border-marun hover:bg-gading cursor-pointer') }}"
                                                >
                                                    <span class="block font-serif text-lg sm:text-xl leading-none">{{ $tbl['code'] }}</span>
                                                    <span class="block text-[10px] uppercase tracking-[0.14em] mt-1 {{ $isChosen ? 'text-gading/80' : 'text-kopi-dim' }}">
                                                        @if($tbl['state'] === 'booked')
                                                            Terisi
                                                        @elseif($tbl['state'] === 'too_small')
                                                            Maks. {{ $tbl['capacity'] }}
                                                        @else
                                                            {{ $tbl['capacity'] }} Kursi
                                                        @endif
                                                    </span>
                                                </button>

                                                @if($cap <= 2)
                                                    <span class="w-1 h-5 shrink-0 {{ $isChosen ? 'bg-marun' : ($tbl['selectable'] ? 'bg-champagne' : 'bg-garis-kuat') }}"></span>
                                                @endif
                                            </div>

                                            @if($cap >= 4)
                                                <div class="flex justify-center gap-3 sm:gap-4 mt-1">
                                                    @for($c = 0; $c < min(3, (int) floor($cap / 2)); $c++)
                                                        <span class="w-4 sm:w-5 h-1 {{ $isChosen ? 'bg-marun' : ($tbl['selectable'] ? 'bg-champagne' : 'bg-garis-kuat') }}"></span>
                                                    @endfor
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>

                                <div class="text-center pt-3 border-t border-garis">
                                    <span class="text-[9px] uppercase tracking-[0.28em] text-kopi-dim">Pintu Masuk Utama</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Meja Ringkas -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between text-xs text-kopi-dim">
                            <span>Daftar Meja ({{ $availability['available_count'] }} dari {{ count($availability['tables']) }} tersedia)</span>
                            <span class="tabular-nums">Slot {{ $timeSlot }} WIB</span>
                        </div>

                        <div class="divide-y divide-garis border-y border-garis">
                            @foreach($availability['tables'] as $tbl)
                                @php $isChosen = $selectedTableId === $tbl['id']; @endphp
                                <button
                                    type="button"
                                    wire:key="table-card-{{ $tbl['id'] }}"
                                    wire:click="selectTable({{ $tbl['id'] }})"
                                    @disabled(! $tbl['selectable'])
                                    class="w-full py-3.5 px-3 text-left flex items-center justify-between gap-4 transition-colors {{ ! $tbl['selectable'] ? 'opacity-50 cursor-not-allowed' : ($isChosen ? 'bg-krem cursor-pointer' : 'hover:bg-kertas cursor-pointer') }}"
                                >
                                    <div>
                                        <span class="font-serif text-xl text-kopi">{{ $tbl['code'] }} — {{ $tbl['name'] }}</span>
                                        <span class="block text-xs text-kopi-muted tabular-nums mt-0.5">{{ $tbl['capacity'] }} kursi · {{ $tbl['zone'] }}</span>
                                    </div>
                                    <span class="text-[10px] uppercase tracking-[0.18em] shrink-0 {{ $isChosen ? 'text-marun font-semibold' : ($tbl['selectable'] ? 'text-champagne-dark' : 'text-kopi-dim') }}">
                                        @if($tbl['state'] === 'booked') Terisi
                                        @elseif($tbl['state'] === 'too_small') Maks. {{ $tbl['capacity'] }}
                                        @elseif($isChosen) Dipilih
                                        @else Tersedia @endif
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Form Konfirmasi (Kanan 5 Kolom) -->
                <div class="lg:col-span-5">
                    <form wire:submit="submitReservation" class="panel-editorial p-7 sm:p-9 space-y-6 lg:sticky lg:top-28">
                        <h2 class="font-serif text-3xl text-kopi border-b border-garis pb-4">Konfirmasi Meja</h2>

                        <dl class="space-y-2 text-xs border-b border-garis pb-4">
                            <div class="flex justify-between">
                                <dt class="text-kopi-dim">Tanggal</dt>
                                <dd class="text-kopi">{{ \Carbon\Carbon::parse($reservationDate)->locale('id')->translatedFormat('d M Y') }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-kopi-dim">Jam (1,5 Jam)</dt>
                                <dd class="text-kopi tabular-nums">{{ $timeSlot }} WIB</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-kopi-dim">Tamu</dt>
                                <dd class="text-kopi tabular-nums">{{ $guestCount }} orang</dd>
                            </div>
                            <div class="flex justify-between pt-2 border-t border-garis">
                                <dt class="text-kopi-dim">Meja Terpilih</dt>
                                @if($selectedTable)
                                    <dd class="text-marun font-medium">{{ $selectedTable['code'] }} · {{ $selectedTable['name'] }}</dd>
                                @else
                                    <dd class="text-kopi-dim italic">Pilih dari denah</dd>
                                @endif
                            </div>
                        </dl>

                        @error('selectedTableId') <p class="text-xs text-marun">{{ $message }}</p> @enderror
                        @error('time_slot') <p class="text-xs text-marun">{{ $message }}</p> @enderror

                        <div class="space-y-4">
                            <div>
                                <label for="rsv_name" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-muted mb-2">Nama Tamu *</label>
                                <input id="rsv_name" type="text" wire:model="customer_name" placeholder="Nama atas reservasi" class="input-editorial">
                                @error('customer_name') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="rsv_wa" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-muted mb-2">Nomor WhatsApp *</label>
                                <input id="rsv_wa" type="tel" wire:model="whatsapp_number" placeholder="0812xxxxxxxx" class="input-editorial tabular-nums">
                                @error('whatsapp_number') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="rsv_notes" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-muted mb-2">Catatan (Opsional)</label>
                                <textarea id="rsv_notes" rows="2" wire:model="notes" placeholder="Kursi bayi, jamuan khusus..." class="input-editorial"></textarea>
                                @error('notes') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            @disabled($availability['all_full'])
                            class="btn-primary w-full cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span wire:loading.remove wire:target="submitReservation">Konfirmasi Reservasi Meja</span>
                            <span wire:loading wire:target="submitReservation">Menyimpan...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
