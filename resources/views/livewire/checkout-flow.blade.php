<div>
    @if($completedOrder)
        <!-- Konfirmasi Pesanan Tersimpan -->
        <div class="max-w-2xl mx-auto card-luxury p-8 sm:p-10 space-y-8">
            <div class="space-y-2 border-b border-garis pb-6">
                <p class="eyebrow">Pesanan Tercatat</p>
                <h2 class="font-serif text-4xl text-kopi">Terima kasih, {{ $completedOrder->customer_name }}.</h2>
                <p class="text-sm text-kopi-muted leading-relaxed">
                    Dapur KAPAU 99 telah menerima pesanan Anda. Simpan nomor pesanan di bawah ini saat pengambilan atau kedatangan.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 bg-gading border border-garis rounded-xl p-6 text-sm">
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Nomor Pesanan</p>
                    <p class="font-serif text-2xl font-semibold text-marun tabular-nums mt-1">{{ $completedOrder->order_number }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Layanan</p>
                    <p class="text-kopi font-medium mt-1.5">{{ $completedOrder->type_label }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Waktu</p>
                    <p class="text-kopi mt-1">{{ $completedOrder->pickup_time }}</p>
                </div>
                <div>
                    <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">WhatsApp</p>
                    <p class="text-kopi tabular-nums mt-1">{{ $completedOrder->whatsapp_number }}</p>
                </div>
                @if($completedOrder->delivery_address)
                    <div class="sm:col-span-2 pt-3 border-t border-garis">
                        <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Alamat Pengantaran</p>
                        <p class="text-kopi mt-1">{{ $completedOrder->delivery_address }}</p>
                    </div>
                @endif
                @if($completedOrder->notes)
                    <div class="sm:col-span-2 pt-3 border-t border-garis">
                        <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Catatan Dapur</p>
                        <p class="text-kopi-muted mt-1">{{ $completedOrder->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="space-y-3">
                <p class="text-xs uppercase tracking-[0.22em] text-kopi-dim">Rincian Hidangan ({{ $completedOrder->total_portions }} Porsi)</p>
                <div class="divide-y divide-garis border-y border-garis">
                    @foreach($completedOrder->items as $item)
                        <div class="py-3.5 flex items-center justify-between text-sm">
                            <div>
                                <span class="text-kopi font-medium">{{ $item->item_name }}</span>
                                <span class="text-kopi-dim tabular-nums ml-2">× {{ $item->quantity }}</span>
                            </div>
                            <span class="text-kopi tabular-nums">{{ $item->formatted_subtotal }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-baseline justify-between pt-2">
                    <span class="text-xs uppercase tracking-[0.22em] text-kopi-muted">Total Pembayaran</span>
                    <span class="font-serif text-3xl font-semibold text-marun tabular-nums">{{ $completedOrder->formatted_total }}</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                @if($whatsAppUrl)
                    <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener" class="btn-primary flex-1">
                        Konfirmasi via WhatsApp
                    </a>
                @endif
                <a href="{{ route('menu.index') }}" class="btn-outline flex-1">
                    Kembali ke Daftar Menu
                </a>
            </div>
        </div>
    @elseif($summary['items']->isEmpty())
        <div class="max-w-xl mx-auto text-center card-luxury p-12 space-y-5">
            <p class="eyebrow">Keranjang Kosong</p>
            <h2 class="font-serif text-4xl text-kopi">Belum ada hidangan yang dipilih.</h2>
            <p class="text-sm text-kopi-muted leading-relaxed">
                Pilih lauk, sayur gulai kapau, sambal giling batu, dan minuman dari daftar menu kami sebelum menyelesaikan pesanan.
            </p>
            <div class="pt-3 flex flex-wrap justify-center gap-3">
                <a href="{{ route('menu.index') }}" class="btn-primary">Pilih Menu Sekarang</a>
                <a href="{{ route('reservation.index') }}" class="btn-outline">Reservasi Meja</a>
            </div>
        </div>
    @else
        <!-- Alur Checkout 2 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <!-- Kiri (7 kolom) -->
            <div class="lg:col-span-7 space-y-8">
                <!-- 1. Tinjau Pesanan -->
                <section class="card-luxury p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between border-b border-garis pb-4">
                        <div>
                            <p class="eyebrow">Langkah 01</p>
                            <h2 class="font-serif text-3xl text-kopi mt-1">Tinjau Pesanan Anda</h2>
                        </div>
                        <a href="{{ route('menu.index') }}" class="text-xs uppercase tracking-[0.18em] text-marun font-medium hover:underline">
                            + Tambah Menu
                        </a>
                    </div>

                    <div class="divide-y divide-garis">
                        @foreach($summary['items'] as $item)
                            <div wire:key="checkout-item-{{ $item['id'] }}" class="py-4 first:pt-0 last:pb-0 flex items-center gap-4">
                                <img
                                    src="{{ $item['image_url'] }}"
                                    alt="{{ $item['name'] }}"
                                    class="w-18 h-18 object-cover rounded-lg bg-krem shrink-0"
                                >
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-serif text-xl font-medium text-kopi truncate">{{ $item['name'] }}</h3>
                                    <p class="text-xs text-kopi-muted tabular-nums mt-0.5">{{ $item['formatted_price'] }} / porsi</p>
                                </div>
                                <div class="inline-flex items-center border border-garis rounded-lg bg-gading">
                                    <button
                                        type="button"
                                        wire:click="decrementItem({{ $item['id'] }})"
                                        class="w-8 h-8 text-kopi-muted hover:text-kopi cursor-pointer"
                                        aria-label="Kurangi"
                                    >−</button>
                                    <span class="w-9 text-center text-xs font-medium text-kopi tabular-nums">{{ $item['quantity'] }}</span>
                                    <button
                                        type="button"
                                        wire:click="incrementItem({{ $item['id'] }})"
                                        class="w-8 h-8 text-kopi-muted hover:text-kopi cursor-pointer"
                                        aria-label="Tambah"
                                    >+</button>
                                </div>
                                <div class="text-right min-w-[92px]">
                                    <p class="text-sm font-semibold text-kopi tabular-nums">{{ $item['formatted_subtotal'] }}</p>
                                    <button
                                        type="button"
                                        wire:click="removeItem({{ $item['id'] }})"
                                        class="text-[11px] text-kopi-dim hover:text-marun mt-0.5 cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($quickComplements->isNotEmpty())
                        <div class="pt-5 border-t border-garis space-y-3">
                            <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Lengkapi Piring Anda</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($quickComplements as $comp)
                                    <button
                                        type="button"
                                        wire:click="quickAdd({{ $comp->id }})"
                                        class="px-3.5 py-2 rounded-lg bg-gading border border-garis hover:border-champagne text-xs text-kopi transition-colors cursor-pointer"
                                    >
                                        + {{ $comp->name }} <span class="text-champagne-dark font-medium tabular-nums ml-1">{{ $comp->formatted_price }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>

                <!-- 2. Cara Menikmati Pesanan & Aturan Pengantaran -->
                <section class="card-luxury p-6 sm:p-8 space-y-6">
                    <div>
                        <p class="eyebrow">Langkah 02</p>
                        <h2 class="font-serif text-3xl text-kopi mt-1">Cara Menikmati Pesanan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <button
                            type="button"
                            wire:click="selectOrderType('pickup')"
                            class="text-left p-5 rounded-xl border transition-editorial cursor-pointer {{ $order_type === 'pickup' ? 'bg-krem border-marun' : 'bg-gading border-garis hover:border-champagne' }}"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-semibold uppercase tracking-[0.22em] text-champagne-dark">Default</span>
                                <span class="w-3.5 h-3.5 rounded-full border {{ $order_type === 'pickup' ? 'border-marun bg-marun' : 'border-kopi-dim/60' }}"></span>
                            </div>
                            <p class="font-serif text-xl font-medium text-kopi mt-3">Ambil di Tempat</p>
                            <p class="text-xs text-kopi-muted mt-1.5 leading-relaxed">
                                Pesanan disiapkan hangat tepat waktu kedatangan Anda di kasir.
                            </p>
                        </button>

                        <button
                            type="button"
                            wire:click="selectOrderType('dine_in')"
                            class="text-left p-5 rounded-xl border transition-editorial cursor-pointer {{ $order_type === 'dine_in' ? 'bg-krem border-marun' : 'bg-gading border-garis hover:border-champagne' }}"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-semibold uppercase tracking-[0.22em] text-kopi-dim">Ruang Makan</span>
                                <span class="w-3.5 h-3.5 rounded-full border {{ $order_type === 'dine_in' ? 'border-marun bg-marun' : 'border-kopi-dim/60' }}"></span>
                            </div>
                            <p class="font-serif text-xl font-medium text-kopi mt-3">Makan di Tempat</p>
                            <p class="text-xs text-kopi-muted mt-1.5 leading-relaxed">
                                Hidangan segera disajikan ke meja saat Anda tiba di KAPAU 99.
                            </p>
                        </button>

                        <button
                            type="button"
                            wire:click="selectOrderType('delivery')"
                            @disabled(! $summary['is_delivery_eligible'])
                            class="text-left p-5 rounded-xl border transition-editorial {{ ! $summary['is_delivery_eligible'] ? 'bg-[#F2EFEA] border-garis opacity-55 cursor-not-allowed' : ($order_type === 'delivery' ? 'bg-krem border-marun cursor-pointer' : 'bg-gading border-garis hover:border-champagne cursor-pointer') }}"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-semibold uppercase tracking-[0.22em] {{ $summary['is_delivery_eligible'] ? 'text-marun' : 'text-kopi-dim' }}">
                                    {{ $summary['is_delivery_eligible'] ? 'Tersedia' : 'Pesanan Besar' }}
                                </span>
                                <span class="w-3.5 h-3.5 rounded-full border {{ $order_type === 'delivery' ? 'border-marun bg-marun' : 'border-kopi-dim/50' }}"></span>
                            </div>
                            <p class="font-serif text-xl font-medium text-kopi mt-3">Antar</p>
                            <p class="text-xs text-kopi-muted mt-1.5 leading-relaxed">
                                Khusus acara, kantor, atau syukuran (min. {{ $summary['min_portions'] }} porsi).
                            </p>
                        </button>
                    </div>

                    <div class="rounded-xl border border-champagne/35 bg-gading p-5 space-y-3">
                        @if($summary['is_delivery_eligible'])
                            <p class="text-sm text-marun font-semibold">
                                Pesanan Anda memenuhi syarat pengantaran pesanan besar ({{ $summary['total_portions'] }} porsi · {{ $summary['formatted_total'] }}).
                            </p>
                            <p class="text-xs text-kopi-muted leading-relaxed">
                                Anda dapat memilih opsi Antar di atas dan mengisi alamat tujuan pengiriman untuk acara, kantor, atau syukuran.
                            </p>
                        @else
                            <p class="text-sm text-kopi leading-relaxed">
                                Pengantaran khusus pesanan besar (min. <span class="text-marun font-semibold tabular-nums">{{ $summary['min_portions'] }} porsi</span> atau total <span class="text-marun font-semibold tabular-nums">{{ $summary['formatted_min_amount'] }}</span>). Untuk acara, kantor, atau syukuran.
                            </p>
                            <div class="space-y-1.5">
                                <div class="h-1.5 w-full bg-krem rounded-full overflow-hidden">
                                    <div class="h-full bg-champagne rounded-full transition-all duration-500" style="width: {{ $summary['delivery_progress'] }}%"></div>
                                </div>
                                <p class="text-xs text-kopi-dim tabular-nums">
                                    Saat ini {{ $summary['total_portions'] }} porsi ({{ $summary['formatted_total'] }}) — kurang {{ $summary['portions_remaining'] }} porsi lagi atau {{ $summary['formatted_amount_remaining'] }} lagi untuk mengaktifkan layanan antar.
                                </p>
                            </div>
                        @endif
                    </div>

                    @error('order_type')
                        <p class="text-xs text-marun">{{ $message }}</p>
                    @enderror
                </section>
            </div>

            <!-- Kanan (5 kolom): Form Checkout -->
            <div class="lg:col-span-5">
                <form wire:submit="submitOrder" class="card-luxury p-6 sm:p-8 space-y-6 lg:sticky lg:top-28">
                    <div>
                        <p class="eyebrow">Langkah 03</p>
                        <h2 class="font-serif text-3xl text-kopi mt-1">Data Pemesan</h2>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="customer_name" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">
                                Nama Lengkap <span class="text-marun">*</span>
                            </label>
                            <input id="customer_name" type="text" wire:model="customer_name" placeholder="Contoh: Ardiansyah Putra" class="input-editorial">
                            @error('customer_name') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="whatsapp_number" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">
                                Nomor WhatsApp <span class="text-marun">*</span>
                            </label>
                            <input id="whatsapp_number" type="tel" wire:model="whatsapp_number" placeholder="0812xxxxxxxx" class="input-editorial tabular-nums">
                            @error('whatsapp_number') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="pickup_preset" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">
                                {{ $order_type === 'delivery' ? 'Waktu Pengantaran' : ($order_type === 'dine_in' ? 'Perkiraan Kedatangan' : 'Waktu Pengambilan') }}
                            </label>
                            <select id="pickup_preset" wire:model.live="pickup_preset" class="input-editorial">
                                <option value="secepatnya">Secepatnya (± 30 menit · Hari ini)</option>
                                <option value="siang">Makan Siang (12:00 – 13:00 WIB)</option>
                                <option value="sore">Sore Hari (16:30 – 17:30 WIB)</option>
                                <option value="malam">Makan Malam (19:00 – 20:00 WIB)</option>
                                <option value="jadwal">Pilih Tanggal &amp; Jam Tertentu</option>
                            </select>
                        </div>

                        @if($pickup_preset === 'jadwal')
                            <div>
                                <label for="custom_pickup_time" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">Tanggal &amp; Jam</label>
                                <input id="custom_pickup_time" type="datetime-local" wire:model="custom_pickup_time" class="input-editorial tabular-nums">
                                @error('custom_pickup_time') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        @if($order_type === 'delivery')
                            <div>
                                <label for="delivery_address" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">
                                    Alamat Pengantaran Lengkap <span class="text-marun">*</span>
                                </label>
                                <textarea id="delivery_address" rows="3" wire:model="delivery_address" placeholder="Nama gedung/kantor, jalan, nomor, dan patokan lokasi..." class="input-editorial"></textarea>
                                @error('delivery_address') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        <div>
                            <label for="notes" class="block text-xs uppercase tracking-[0.2em] text-kopi-muted mb-2">
                                Catatan untuk Dapur (Opsional)
                            </label>
                            <textarea id="notes" rows="2" wire:model="notes" placeholder="Misalnya: kuah dipisah, sambal ijo terpisah, tanpa kol..." class="input-editorial"></textarea>
                            @error('notes') <p class="text-xs text-marun mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t border-garis space-y-2.5 text-sm">
                        <div class="flex justify-between text-kopi-muted">
                            <span>Jumlah Porsi</span>
                            <span class="tabular-nums text-kopi font-medium">{{ $summary['total_portions'] }} porsi</span>
                        </div>
                        <div class="flex justify-between text-kopi-muted">
                            <span>Layanan</span>
                            <span class="text-kopi font-medium">{{ \App\Models\Order::TYPES[$order_type] ?? 'Ambil di Tempat' }}</span>
                        </div>
                        <div class="flex items-baseline justify-between pt-3 border-t border-garis">
                            <span class="text-xs uppercase tracking-[0.22em] text-kopi-muted">Total Pesanan</span>
                            <span class="font-serif text-3xl font-semibold text-marun tabular-nums">{{ $summary['formatted_total'] }}</span>
                        </div>
                    </div>

                    <button type="submit" wire:loading.attr="disabled" class="btn-primary w-full cursor-pointer disabled:opacity-60">
                        <span wire:loading.remove wire:target="submitOrder">Buat Pesanan Sekarang</span>
                        <span wire:loading wire:target="submitOrder">Menyimpan Pesanan...</span>
                    </button>

                    <p class="text-[11px] text-kopi-dim leading-relaxed text-center">
                        Setelah pesanan tersimpan, Anda akan mendapatkan nomor pesanan dan tautan konfirmasi WhatsApp.
                    </p>
                </form>
            </div>
        </div>
    @endif
</div>
