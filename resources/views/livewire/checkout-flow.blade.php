<div>
    @if($completedOrder)
        <!-- Struk Konfirmasi Pesanan ala GrabFood -->
        <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-garis shadow-xs overflow-hidden">
            <div class="bg-grab px-6 sm:px-8 py-7 text-white space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-xs font-semibold">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M20 6 9 17l-5-5"/>
                    </svg>
                    Pesanan Berhasil Dicatat
                </div>
                <h2 class="font-serif text-3xl sm:text-4xl text-white">Terima kasih, {{ $completedOrder->customer_name }}.</h2>
                <p class="text-xs sm:text-sm text-white/85">
                    Tunjukkan nomor pesanan berikut saat pengambilan atau kedatangan di KAPAU 99 Cisarua.
                </p>
            </div>

            <div class="p-6 sm:p-8 space-y-6">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm pb-6 border-b border-garis">
                    <div class="p-3.5 rounded-xl bg-[#FAF8F4] border border-garis">
                        <dt class="text-[11px] text-kopi-dim">Nomor Pesanan</dt>
                        <dd class="font-serif text-2xl text-grab font-semibold tabular-nums mt-0.5">{{ $completedOrder->order_number }}</dd>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#FAF8F4] border border-garis">
                        <dt class="text-[11px] text-kopi-dim">Layanan</dt>
                        <dd class="font-semibold text-kopi mt-1">{{ $completedOrder->type_label }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] text-kopi-dim">Waktu</dt>
                        <dd class="text-kopi font-medium mt-0.5">{{ $completedOrder->pickup_time }}</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] text-kopi-dim">Nomor WhatsApp</dt>
                        <dd class="text-kopi font-medium tabular-nums mt-0.5">{{ $completedOrder->whatsapp_number }}</dd>
                    </div>
                    @if($completedOrder->delivery_address)
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] text-kopi-dim">Alamat Pengantaran</dt>
                            <dd class="text-kopi mt-0.5">{{ $completedOrder->delivery_address }}</dd>
                        </div>
                    @endif
                    @if($completedOrder->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-[11px] text-kopi-dim">Catatan Dapur</dt>
                            <dd class="text-kopi-muted mt-0.5">{{ $completedOrder->notes }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="space-y-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.16em] text-kopi-dim">Rincian ({{ $completedOrder->total_portions }} Porsi)</p>
                    <div class="divide-y divide-garis border-y border-garis">
                        @foreach($completedOrder->items as $item)
                            <div class="py-3 flex items-center justify-between text-sm">
                                <span class="text-kopi">{{ $item->item_name }} <span class="text-kopi-dim tabular-nums ml-1">&times; {{ $item->quantity }}</span></span>
                                <span class="font-semibold tabular-nums text-kopi">{{ $item->formatted_subtotal }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="flex items-baseline justify-between pt-2">
                        <span class="text-sm font-semibold text-kopi">Total Pembayaran</span>
                        <span class="font-serif text-3xl font-semibold text-grab tabular-nums">{{ $completedOrder->formatted_total }}</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    @if($whatsAppUrl)
                        <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener" class="btn-grab flex-1">
                            Konfirmasi via WhatsApp
                        </a>
                    @endif
                    <a href="{{ route('menu.index') }}" class="btn-outline rounded-xl flex-1">
                        Pesan Menu Lain
                    </a>
                </div>
            </div>
        </div>
    @elseif($summary['items']->isEmpty())
        <div class="max-w-xl mx-auto bg-white rounded-2xl border border-garis p-10 sm:p-14 text-center space-y-5">
            <div class="w-14 h-14 rounded-full bg-grab-soft text-grab mx-auto flex items-center justify-center">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </div>
            <h2 class="font-serif text-4xl text-kopi">Keranjang Anda masih kosong.</h2>
            <p class="text-sm text-kopi-muted leading-relaxed">
                Pilih rendang, gulai tambusu, dendeng batokok, sambal ijo, dan minuman khas Nagari Kapau terlebih dahulu.
            </p>
            <div class="pt-2 flex flex-wrap justify-center gap-3">
                <a href="{{ route('menu.index') }}" class="btn-grab">Pilih Hidangan Sekarang</a>
                <a href="{{ route('reservation.index') }}" class="btn-outline rounded-xl">Reservasi Meja</a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            <!-- KIRI (7 kolom): Mode Layanan, Daftar Item & Pelengkap ala GrabFood -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Kartu Pilih Layanan -->
                <section class="bg-white rounded-2xl border border-garis p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-serif text-2xl sm:text-3xl text-kopi">Pilihan Layanan</h2>
                        <span class="text-xs text-kopi-dim">Estimasi &plusmn; 25–30 mnt</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <button
                            type="button"
                            wire:click="selectOrderType('pickup')"
                            class="text-left p-4 rounded-xl border-2 transition-all cursor-pointer {{ $order_type === 'pickup' ? 'bg-grab-soft/70 border-grab' : 'bg-[#FAF8F4] border-transparent hover:border-garis-kuat' }}"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold {{ $order_type === 'pickup' ? 'text-grab' : 'text-kopi' }}">Ambil Sendiri</span>
                                @if($order_type === 'pickup')
                                    <span class="w-4 h-4 rounded-full bg-grab text-white inline-flex items-center justify-center text-[10px]">&#10003;</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-kopi-muted mt-1 leading-relaxed">Disiapkan hangat sesuai jam kedatangan di kasir.</p>
                        </button>

                        <button
                            type="button"
                            wire:click="selectOrderType('dine_in')"
                            class="text-left p-4 rounded-xl border-2 transition-all cursor-pointer {{ $order_type === 'dine_in' ? 'bg-grab-soft/70 border-grab' : 'bg-[#FAF8F4] border-transparent hover:border-garis-kuat' }}"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold {{ $order_type === 'dine_in' ? 'text-grab' : 'text-kopi' }}">Makan di Tempat</span>
                                @if($order_type === 'dine_in')
                                    <span class="w-4 h-4 rounded-full bg-grab text-white inline-flex items-center justify-center text-[10px]">&#10003;</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-kopi-muted mt-1 leading-relaxed">Langsung disajikan hangat ke meja saat Anda tiba.</p>
                        </button>

                        <button
                            type="button"
                            wire:click="selectOrderType('delivery')"
                            @disabled(! $summary['is_delivery_eligible'])
                            class="text-left p-4 rounded-xl border-2 transition-all {{ ! $summary['is_delivery_eligible'] ? 'bg-[#F5F2EC] border-transparent opacity-55 cursor-not-allowed' : ($order_type === 'delivery' ? 'bg-grab-soft/70 border-grab cursor-pointer' : 'bg-[#FAF8F4] border-transparent hover:border-garis-kuat cursor-pointer') }}"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-bold {{ $order_type === 'delivery' ? 'text-grab' : 'text-kopi' }}">Antar (Besar)</span>
                                @if($order_type === 'delivery')
                                    <span class="w-4 h-4 rounded-full bg-grab text-white inline-flex items-center justify-center text-[10px]">&#10003;</span>
                                @endif
                            </div>
                            <p class="text-[11px] text-kopi-muted mt-1 leading-relaxed">Khusus min. {{ $summary['min_portions'] }} porsi atau {{ $summary['formatted_min_amount'] }}.</p>
                        </button>
                    </div>

                    <!-- Meteran Syarat Pengantaran -->
                    <div class="p-3.5 rounded-xl bg-[#FAF8F4] border border-garis space-y-2 text-xs">
                        @if($summary['is_delivery_eligible'])
                            <p class="text-grab font-semibold">
                                Syarat pengantaran pesanan besar terpenuhi ({{ $summary['total_portions'] }} porsi &middot; {{ $summary['formatted_total'] }}).
                            </p>
                        @else
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-kopi-muted">
                                    Tambah <strong class="text-kopi tabular-nums">{{ $summary['portions_remaining'] }} porsi</strong> atau <strong class="text-kopi tabular-nums">{{ $summary['formatted_amount_remaining'] }}</strong> lagi untuk mengaktifkan layanan Antar.
                                </span>
                                <span class="font-bold text-grab tabular-nums shrink-0">{{ $summary['delivery_progress'] }}%</span>
                            </div>
                            <div class="h-1.5 rounded-full bg-garis overflow-hidden">
                                <div class="h-full rounded-full bg-grab transition-all duration-300" style="width: {{ $summary['delivery_progress'] }}%"></div>
                            </div>
                        @endif
                    </div>

                    @error('order_type') <p class="text-xs text-marun">{{ $message }}</p> @enderror
                </section>

                <!-- Kartu Daftar Pesanan -->
                <section class="bg-white rounded-2xl border border-garis p-5 sm:p-6 space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-garis">
                        <h2 class="font-serif text-2xl sm:text-3xl text-kopi">Ringkasan Pesanan</h2>
                        <a href="{{ route('menu.index') }}" class="text-xs font-semibold text-grab hover:text-grab-hover">+ Tambah Menu</a>
                    </div>

                    <div class="divide-y divide-garis">
                        @foreach($summary['items'] as $item)
                            <div wire:key="checkout-item-{{ $item['id'] }}" class="py-4 flex items-center gap-3.5">
                                <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-16 h-16 rounded-xl object-cover bg-krem border border-garis shrink-0">
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-semibold text-sm sm:text-[15px] text-kopi truncate">{{ $item['name'] }}</h3>
                                    <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $item['formatted_price'] }} / porsi</p>
                                    @if(! empty($item['note']))
                                        <p class="text-[11px] text-grab font-medium mt-1 truncate">Catatan: {{ $item['note'] }}</p>
                                    @endif
                                </div>
                                <div class="flex flex-col items-end gap-1.5 shrink-0">
                                    <p class="text-sm font-bold text-kopi tabular-nums">{{ $item['formatted_subtotal'] }}</p>
                                    <div class="inline-flex items-center border border-grab/70 rounded-full bg-white">
                                        <button type="button" wire:click="decrementItem({{ $item['id'] }})" class="w-7 h-7 text-grab font-bold hover:bg-grab-soft rounded-l-full cursor-pointer" aria-label="Kurangi">&minus;</button>
                                        <span class="w-7 text-center text-xs font-bold text-kopi tabular-nums">{{ $item['quantity'] }}</span>
                                        <button type="button" wire:click="incrementItem({{ $item['id'] }})" class="w-7 h-7 text-grab font-bold hover:bg-grab-soft rounded-r-full cursor-pointer" aria-label="Tambah">+</button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($quickComplements->isNotEmpty())
                        <div class="pt-4 border-t border-garis space-y-3">
                            <p class="text-xs font-semibold text-kopi">Lengkapi Pesanan Anda</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($quickComplements as $comp)
                                    <button
                                        type="button"
                                        wire:key="comp-{{ $comp->id }}"
                                        wire:click="quickAdd({{ $comp->id }})"
                                        class="flex items-center justify-between gap-3 p-2.5 rounded-xl border border-garis hover:border-grab bg-[#FAF8F4] hover:bg-white transition-all text-left cursor-pointer"
                                    >
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <img src="{{ $comp->image_url }}" alt="{{ $comp->name }}" class="w-10 h-10 rounded-lg object-cover bg-krem shrink-0">
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold text-kopi truncate">{{ $comp->name }}</p>
                                                <p class="text-[11px] text-kopi-dim tabular-nums">{{ $comp->formatted_price }}</p>
                                            </div>
                                        </div>
                                        <span class="w-6 h-6 rounded-full bg-grab text-white text-sm font-bold inline-flex items-center justify-center shrink-0">+</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>
            </div>

            <!-- KANAN (5 kolom): Gate Login Google Wajib + Form Data Pemesan -->
            <div class="lg:col-span-5 space-y-5 lg:sticky lg:top-24">
                @guest
                    <!-- Gate Login Google Wajib Sebelum Pesan -->
                    <div class="bg-white rounded-2xl border-2 border-grab/40 shadow-sm p-6 sm:p-7 space-y-5">
                        <div class="space-y-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-grab-soft text-[11px] font-semibold text-grab">
                                Verifikasi Akun Diperlukan
                            </span>
                            <h2 class="font-serif text-3xl text-kopi leading-tight">
                                Masuk dengan Google untuk Memesan
                            </h2>
                            <p class="text-xs sm:text-sm text-kopi-muted leading-relaxed">
                                Demi keamanan dan kemudahan konfirmasi dapur, silakan masuk menggunakan akun Google Anda terlebih dahulu. Keranjang belanja Anda (<strong class="text-kopi tabular-nums">{{ $summary['total_portions'] }} porsi · {{ $summary['formatted_total'] }}</strong>) tetap tersimpan otomatis.
                            </p>
                        </div>

                        <a
                            href="{{ route('auth.google.redirect', ['redirect' => '/pesan']) }}"
                            class="w-full inline-flex items-center justify-center gap-3 px-5 py-3.5 rounded-xl bg-white border-2 border-kopi/85 hover:bg-kopi hover:text-gading text-kopi text-sm font-semibold transition-all shadow-2xs"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45a5.52 5.52 0 0 1-2.4 3.62v3h3.88c2.27-2.09 3.56-5.17 3.56-8.65z"/>
                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.88-3c-1.07.72-2.44 1.15-4.05 1.15-3.12 0-5.76-2.1-6.7-4.93H1.3v3.09A12 12 0 0 0 12 24z"/>
                                <path fill="#FBBC05" d="M5.3 14.31A7.2 7.2 0 0 1 4.92 12c0-.8.14-1.58.38-2.31V6.6H1.3A12 12 0 0 0 0 12c0 1.94.46 3.77 1.3 5.4l4-3.09z"/>
                                <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.3 6.6l4 3.09c.94-2.83 3.58-4.93 6.7-4.93z"/>
                            </svg>
                            <span>Lanjutkan dengan Google</span>
                        </a>

                        @if(! $googleConfigured && app()->environment('local'))
                            <div class="rounded-xl bg-[#FAF8F4] border border-garis p-3.5 text-[11px] text-kopi-muted leading-relaxed">
                                <strong class="text-kopi">Info Lokal:</strong> Isi <code class="font-mono text-[10px]">GOOGLE_CLIENT_ID</code> &amp; <code class="font-mono text-[10px]">GOOGLE_CLIENT_SECRET</code> di <code class="font-mono text-[10px]">.env</code> untuk mengaktifkan OAuth Google.
                            </div>
                        @endif

                        <div class="pt-4 border-t border-garis flex items-baseline justify-between">
                            <span class="text-xs text-kopi-muted">Total Pesanan</span>
                            <span class="font-serif text-3xl font-semibold text-kopi tabular-nums">{{ $summary['formatted_total'] }}</span>
                        </div>
                    </div>
                @else
                    <!-- Terverifikasi Google: Formulir Checkout Lengkap -->
                    <form wire:submit="submitOrder" class="bg-white rounded-2xl border border-garis shadow-xs p-6 sm:p-7 space-y-5">
                        <!-- Strip Akun Google Aktif -->
                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-grab-soft/75 border border-grab-border">
                            <div class="flex items-center gap-3 min-w-0">
                                @if(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" referrerpolicy="no-referrer" class="w-9 h-9 rounded-full object-cover border border-white shrink-0">
                                @else
                                    <span class="w-9 h-9 rounded-full bg-grab text-white text-xs font-bold inline-flex items-center justify-center uppercase shrink-0">
                                        {{ mb_substr(auth()->user()->name, 0, 1) }}
                                    </span>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-kopi truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] text-kopi-muted truncate">{{ auth()->user()->email }}</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-grab shrink-0">Terverifikasi</span>
                        </div>

                        @error('auth')
                            <div class="rounded-xl border border-marun/30 bg-marun/8 px-3.5 py-2.5 text-xs text-marun">
                                {{ $message }}
                            </div>
                        @enderror

                        <div class="space-y-4">
                            <div>
                                <label for="customer_name" class="block text-xs font-semibold text-kopi mb-1.5">Nama Penerima *</label>
                                <input id="customer_name" type="text" wire:model="customer_name" placeholder="Nama lengkap Anda" class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white">
                                @error('customer_name') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="whatsapp_number" class="block text-xs font-semibold text-kopi mb-1.5">Nomor WhatsApp *</label>
                                <input id="whatsapp_number" type="tel" wire:model="whatsapp_number" placeholder="0852xxxxxxxx" class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi tabular-nums focus:outline-none focus:border-grab focus:bg-white">
                                @error('whatsapp_number') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="pickup_preset" class="block text-xs font-semibold text-kopi mb-1.5">
                                    {{ $order_type === 'delivery' ? 'Waktu Pengantaran' : ($order_type === 'dine_in' ? 'Perkiraan Kedatangan' : 'Waktu Pengambilan') }}
                                </label>
                                <select id="pickup_preset" wire:model.live="pickup_preset" class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white">
                                    <option value="secepatnya">Secepatnya (&plusmn; 30 menit · Hari ini)</option>
                                    <option value="siang">Makan Siang (12:00 – 13:00 WIB)</option>
                                    <option value="sore">Sore Hari (16:30 – 17:30 WIB)</option>
                                    <option value="malam">Makan Malam (19:00 – 20:00 WIB)</option>
                                    <option value="jadwal">Pilih Tanggal &amp; Jam Tertentu</option>
                                </select>
                            </div>

                            @if($pickup_preset === 'jadwal')
                                <div>
                                    <label for="custom_pickup_time" class="block text-xs font-semibold text-kopi mb-1.5">Tanggal &amp; Jam</label>
                                    <input id="custom_pickup_time" type="datetime-local" wire:model="custom_pickup_time" class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi tabular-nums focus:outline-none focus:border-grab focus:bg-white">
                                    @error('custom_pickup_time') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            @if($order_type === 'delivery')
                                <div>
                                    <label for="delivery_address" class="block text-xs font-semibold text-kopi mb-1.5">Alamat Pengantaran Lengkap *</label>
                                    <textarea id="delivery_address" rows="3" wire:model="delivery_address" placeholder="Nama villa/hotel/kantor, jalan, nomor, dan patokan lokasi..." class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"></textarea>
                                    @error('delivery_address') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            <div>
                                <label for="notes" class="block text-xs font-semibold text-kopi mb-1.5">Catatan Tambahan (Opsional)</label>
                                <textarea id="notes" rows="2" wire:model="notes" placeholder="Bungkus terpisah, tambahan sendok, dll..." class="w-full rounded-xl border border-garis bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-kopi focus:outline-none focus:border-grab focus:bg-white"></textarea>
                                @error('notes') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="pt-4 border-t border-garis space-y-2 text-xs">
                            <div class="flex justify-between text-kopi-muted">
                                <span>Jumlah Porsi</span>
                                <span class="font-semibold text-kopi tabular-nums">{{ $summary['total_portions'] }} porsi</span>
                            </div>
                            <div class="flex justify-between text-kopi-muted">
                                <span>Layanan</span>
                                <span class="font-semibold text-kopi">{{ \App\Models\Order::TYPES[$order_type] ?? 'Ambil di Tempat' }}</span>
                            </div>
                            <div class="flex items-baseline justify-between pt-3 border-t border-garis">
                                <span class="text-sm font-bold text-kopi">Total Pembayaran</span>
                                <span class="font-serif text-3xl font-semibold text-grab tabular-nums">{{ $summary['formatted_total'] }}</span>
                            </div>
                        </div>

                        <button type="submit" wire:loading.attr="disabled" class="btn-grab w-full cursor-pointer disabled:opacity-60">
                            <span wire:loading.remove wire:target="submitOrder">Buat Pesanan &middot; {{ $summary['formatted_total'] }}</span>
                            <span wire:loading wire:target="submitOrder">Menyimpan Pesanan...</span>
                        </button>
                    </form>

                    @if($recentUserOrders->isNotEmpty())
                        <div class="bg-white rounded-2xl border border-garis p-5 space-y-3">
                            <p class="text-xs font-semibold text-kopi">Pesanan Terakhir Anda</p>
                            <div class="divide-y divide-garis">
                                @foreach($recentUserOrders as $past)
                                    <div class="py-2.5 flex items-center justify-between text-xs">
                                        <div>
                                            <p class="font-semibold text-kopi tabular-nums">{{ $past->order_number }}</p>
                                            <p class="text-[11px] text-kopi-dim">{{ $past->created_at->format('d M Y, H:i') }} &middot; {{ $past->status_label }}</p>
                                        </div>
                                        <span class="font-bold text-kopi tabular-nums">{{ $past->formatted_total }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endguest
            </div>
        </div>
    @endif
</div>
