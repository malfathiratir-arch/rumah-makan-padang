<x-layouts.admin title="Pengaturan Restoran">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-3xl space-y-8">
        @csrf
        @method('PUT')

        <section class="panel-editorial p-6 sm:p-9 space-y-6">
            <div class="border-b border-garis pb-4">
                <p class="eyebrow">Kebijakan Pengantaran</p>
                <h2 class="font-serif text-3xl text-kopi mt-1">Batas Minimum Pesanan Besar</h2>
                <p class="text-xs text-kopi-muted mt-1.5 leading-relaxed">
                    Opsi "Antar" di halaman checkout hanya aktif jika pesanan memenuhi salah satu syarat di bawah ini (jumlah porsi ATAU total nominal).
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="delivery_min_portions" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Minimum Jumlah Porsi *</label>
                    <input id="delivery_min_portions" type="number" name="delivery_min_portions" min="1" max="500" value="{{ old('delivery_min_portions', $settings['delivery_min_portions']) }}" required class="input-editorial tabular-nums">
                </div>
                <div>
                    <label for="delivery_min_amount" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Minimum Total Nominal (Rp) *</label>
                    <input id="delivery_min_amount" type="number" name="delivery_min_amount" min="0" step="50000" value="{{ old('delivery_min_amount', $settings['delivery_min_amount']) }}" required class="input-editorial tabular-nums">
                </div>
            </div>
        </section>

        <section class="panel-editorial p-6 sm:p-9 space-y-6">
            <div class="border-b border-garis pb-4">
                <p class="eyebrow">Jadwal Dapur</p>
                <h2 class="font-serif text-3xl text-kopi mt-1">Jam Operasional &amp; Slot Reservasi</h2>
                <p class="text-xs text-kopi-muted mt-1.5">Slot reservasi 1,5 jam di halaman reservasi otomatis mengikuti jam buka dan tutup di sini.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="opening_time" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Jam Buka (WIB) *</label>
                    <input id="opening_time" type="time" name="opening_time" value="{{ old('opening_time', $settings['opening_time']) }}" required class="input-editorial tabular-nums">
                </div>
                <div>
                    <label for="closing_time" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Jam Tutup (WIB) *</label>
                    <input id="closing_time" type="time" name="closing_time" value="{{ old('closing_time', $settings['closing_time']) }}" required class="input-editorial tabular-nums">
                </div>
                <div>
                    <label for="opening_days" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Hari Buka *</label>
                    <input id="opening_days" type="text" name="opening_days" value="{{ old('opening_days', $settings['opening_days']) }}" required class="input-editorial">
                </div>
            </div>
        </section>

        <section class="panel-editorial p-6 sm:p-9 space-y-6">
            <div class="border-b border-garis pb-4">
                <p class="eyebrow">Kontak &amp; Lokasi</p>
                <h2 class="font-serif text-3xl text-kopi mt-1">WhatsApp &amp; Alamat Rumah Makan</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="whatsapp_number" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Nomor WhatsApp (Format 628xxx) *</label>
                    <input id="whatsapp_number" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" required class="input-editorial tabular-nums">
                </div>
                <div>
                    <label for="phone_display" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Nomor Telepon Tampilan *</label>
                    <input id="phone_display" type="text" name="phone_display" value="{{ old('phone_display', $settings['phone_display']) }}" required class="input-editorial tabular-nums">
                </div>
            </div>

            <div>
                <label for="address" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Alamat Lengkap *</label>
                <textarea id="address" name="address" rows="2" required class="input-editorial">{{ old('address', $settings['address']) }}</textarea>
            </div>

            <div>
                <label for="maps_link_url" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Tautan Google Maps</label>
                <input id="maps_link_url" type="url" name="maps_link_url" value="{{ old('maps_link_url', $settings['maps_link_url']) }}" class="input-editorial text-sm">
            </div>
        </section>

        <div class="flex justify-end">
            <button type="submit" class="btn-ink px-8 cursor-pointer">Simpan Seluruh Pengaturan</button>
        </div>
    </form>
</x-layouts.admin>
