<div>
    @if($completedOrder)
        <div class="max-w-2xl mx-auto panel-editorial p-8 sm:p-12 space-y-8">
            <div class="space-y-2 border-b border-garis pb-6">
                <p class="eyebrow">Pesanan Tercatat</p>
                <h2 class="font-serif text-4xl text-kopi">Terima kasih, {{ $completedOrder->customer_name }}.</h2>
                <p class="text-sm text-kopi-muted leading-relaxed">
                    Simpan nomor pesanan di bawah ini saat pengambilan atau kedatangan di KAPAU 99.
                </p>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-8 text-sm border-b border-garis pb-6">
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Nomor Pesanan</dt>
                    <dd class="font-serif text-2xl text-marun tabular-nums mt-1">{{ $completedOrder->order_number }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Layanan</dt>
                    <dd class="text-kopi mt-1.5">{{ $completedOrder->type_label }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Waktu</dt>
                    <dd class="text-kopi mt-1">{{ $completedOrder->pickup_time }}</dd>
                </div>
                <div>
                    <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">WhatsApp</dt>
                    <dd class="text-kopi tabular-nums mt-1">{{ $completedOrder->whatsapp_number }}</dd>
                </div>
                @if($completedOrder->delivery_address)
                    <div class="sm:col-span-2">
                        <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Alamat Pengantaran</dt>
                        <dd class="text-kopi mt-1">{{ $completedOrder->delivery_address }}</dd>
                    </div>
                @endif
                @if($completedOrder->notes)
                    <div class="sm:col-span-2">
                        <dt class="text-[10px] uppercase tracking-[0.22em] text-kopi-dim">Catatan Dapur</dt>
                        <dd class="text-kopi-muted mt-1">{{ $completedOrder->notes }}</dd>
                    </div>
                @endif
            </dl>

            <div class="space-y-3">
                <p class="text-[10px] uppercase tracking-[0.24em] text-kopi-dim">Rincian ({{ $completedOrder->total_portions }} Porsi)</p>
                <div class="divide-y divide-garis border-y border-garis">
                    @foreach($completedOrder->items as $item)
                        <div class="py-3 flex items-center justify-between text-sm">
                            <span>{{ $item->item_name }} <span class="text-kopi-dim tabular-nums ml-1.5">× {{ $item->quantity }}</span></span>
                            <span class="tabular-nums text-kopi">{{ $item->formatted_subtotal }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="flex items-baseline justify-between pt-2">
                    <span class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Total</span>
                    <span class="font-serif text-3xl text-kopi tabular-nums">{{ $completedOrder->formatted_total }}</span>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                @if($whatsAppUrl)
                    <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener" class="btn-primary flex-1">
                        Konfirmasi via WhatsApp
                    </a>
                @endif
                <a href="{{ route('menu.index') }}" class="btn-outline flex-1">
                    Kembali ke Menu
                </a>
            </div>
        </div>
    @elseif($summary['items']->isEmpty())
        <div class="max-w-lg mx-auto text-center py-20 space-y-5">
            <h2 class="font-serif text-4xl text-kopi">Keranjang masih kosong.</h2>
            <p class="text-sm text-kopi-muted leading-relaxed">
                Pilih lauk, sayur gulai kapau, sambal giling batu, dan minuman dari daftar menu kami terlebih dahulu.
            </p>
            <div class="pt-3 flex flex-wrap justify-center gap-4">
                <a href="{{ route('menu.index') }}" class="btn-primary">Buka Daftar Menu</a>
                <a href="{{ route('reservation.index') }}" class="btn-outline">Reservasi Meja</a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            <!-- Kiri (7 kolom): Daftar Item & Pilihan Layanan -->
            <div class="lg:col-span-7 space-y-12">
                <section class="space-y-5">
                    <div class="flex items-baseline justify-between border-b border-garis pb-3">
                        <h2 class="font-serif text-3xl text-kopi">Ringkasan Pesanan</h2>
                        <a href="{{ route('menu.index') }}" class="text-[11px] uppercase tracking-[0.2em] text-marun hover:underline">+ Tambah Menu</a>
                    </div>

                    <div class="divide-y divide-garis">
                        @foreach($summary['items'] as $item)
                            <div wire:key="checkout-item-{{ $item['id'] }}" class="py-4 flex items-center justify-between gap-4">
                                <div class="min-w-0 flex-1">
                                    <h3 class="font-serif text-xl text-kopi truncate">{{ $item['name'] }}</h3>
                                    <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $item['formatted_price'] }} / porsi</p>
                                </div>
                                <div class="inline-flex items-center border border-garis-kuat bg-kertas">
                                    <button type="button" wire:click="decrementItem({{ $item['id'] }})" class="w-8 h-8 text-kopi-muted hover:text-kopi cursor-pointer" aria-label="Kurangi">−</button>
                                    <span class="w-8 text-center text-xs text-kopi tabular-nums">{{ $item['quantity'] }}</span>
                                    <button type="button" wire:click="incrementItem({{ $item['id'] }})" class="w-8 h-8 text-kopi-muted hover:text-kopi cursor-pointer" aria-label="Tambah">+</button>
                                </div>
                                <div class="text-right min-w-[92px]">
                                    <p class="text-sm text-kopi font-medium tabular-nums">{{ $item['formatted_subtotal'] }}</p>
                                    <button type="button" wire:click="removeItem({{ $item['id'] }})" class="text-[11px] text-kopi-dim hover:text-marun cursor-pointer">Hapus</button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($quickComplements->isNotEmpty())
                        <div class="pt-4 border-t border-garis space-y-3">
                            <p class="text-[10px] uppercase tracking-[0.24em] text-kopi-dim">Pelengkap</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($quickComplements as $comp)
                                    <button
                                        type="button"
                                        wire:click="quickAdd({{ $comp->id }})"
                                        class="px-3 py-1.5 border border-garis-kuat hover:border-kopi text-xs text-kopi bg-kertas transition-colors cursor-pointer"
                                    >
                                        + {{ $comp->name }} <span class="text-kopi-dim tabular-nums ml-1">{{ $comp->formatted_price }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>

                <!-- Pilihan Layanan & Aturan Pengantaran Pesanan Besar -->
                <section class="space-y-5">
                    <div class="border-b border-garis pb-3">
                        <h2 class="font-serif text-3xl text-kopi">Cara Pengambilan</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <button
                            type="button"
                            wire:click="selectOrderType('pickup')"
                            class="text-left p-5 border transition-colors cursor-pointer {{ $order_type === 'pickup' ? 'bg-krem border-kopi' : 'bg-kertas border-garis hover:border-garis-kuat' }}"
                        >
                            <p class="font-serif text-xl text-kopi">Ambil di Tempat</p>
                            <p class="text-xs text-kopi-muted mt-1.5 leading-relaxed">Disiapkan hangat sesuai jam kedatangan di kasir.</p>
                        </button>

                        <button
                            type="button"
                            wire:click="selectOrderType('dine_in')"
                            class="text-left p-5 border transition-colors cursor-pointer {{ $order_type === 'dine_in' ? 'bg-krem border-kopi' : 'bg-kertas border-garis hover:border-garis-kuat' }}"
                        >
                            <p class="font-serif text-xl text-kopi">Makan di Tempat</p>
                            <p class="text-xs text-kopi-muted mt-1.5 leading-relaxed">Langsung disajikan ke meja saat Anda tiba.</p>
                        </button>

                        <button
                            type="button"
                            wire:click="selectOrderType('delivery')"
                            @disabled(! $summary['is_delivery_eligible'])
                            class="text-left p-5 border transition-colors {{ ! $summary['is_delivery_eligible'] ? 'bg-gading border-garis opacity-50 cursor-not-allowed' : ($order_type === 'delivery' ? 'bg-krem border-kopi cursor-pointer' : 'bg-kertas border-garis hover:border-garis-kuat cursor-pointer') }}"
                        >
                            <p class="font-serif text-xl text-kopi">Antar</p>
                            <p class="text-xs text-kopi-muted mt-1.5 leading-relaxed">Khusus pesanan besar (min. {{ $summary['min_portions'] }} porsi).</p>
                        </button>
                    </div>

                    <div class="border-l-2 border-champagne pl-5 py-1 space-y-2 text-sm">
                        @if($summary['is_delivery_eligible'])
                            <p class="text-marun font-medium">
                                Pesanan Anda memenuhi syarat pengantaran pesanan besar ({{ $summary['total_portions'] }} porsi · {{ $summary['formatted_total'] }}).
                            </p>
                            <p class="text-xs text-kopi-muted">Pilih opsi Antar di atas dan lengkapi alamat pengiriman untuk acara, kantor, atau syukuran.</p>
                        @else
                            <p class="text-kopi leading-relaxed">
                                Pengantaran khusus pesanan besar (min. <span class="tabular-nums font-medium">{{ $summary['min_portions'] }} porsi</span> atau total <span class="tabular-nums font-medium">{{ $summary['formatted_min_amount'] }}</span>). Untuk acara, kantor, atau syukuran.
                            </p>
                            <p class="text-xs text-kopi-dim tabular-nums">
                                Saat ini {{ $summary['total_portions'] }} porsi ({{ $summary['formatted_total'] }}) — kurang {{ $summary['portions_remaining'] }} porsi lagi atau {{ $summary['formatted_amount_remaining'] }} lagi untuk mengaktifkan layanan antar.
                            </p>
                        @endif
                    </div>

                    @error('order_type') <p class="text-xs text-marun">{{ $message }}</p> @enderror
                </section>
            </div>

            <!-- Kanan (5 kolom): Form Pemesan -->
            <div class="lg:col-span-5">
                <form wire:submit="submitOrder" class="panel-editorial p-7 sm:p-9 space-y-6 lg:sticky lg:top-28">
                    <h2 class="font-serif text-3xl text-kopi border-b border-garis pb-4">Data Pemesan</h2>

                    <div class="space-y-4">
                        <div>
                            <label for="customer_name" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-muted mb-2">Nama Lengkap *</label>
                            <input id="customer_name" type="text" wire:model="customer_name" placeholder="Ardiansyah Putra" class="input-editorial">
                            @error('customer_name') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="whatsapp_number" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-muted mb-2">Nomor WhatsApp *</label>
                            <input id="whatsapp_number" type="tel" wire:model="whatsapp_number" placeholder="0812xxxxxxxx" class="input-editorial tabular-nums">
                            @error('whatsapp_number') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="pickup_preset" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-muted mb-2">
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
                                <label for="custom_pickup_time" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-muted mb-2">Tanggal &amp; Jam</label>
                                <input id="custom_pickup_time" type="datetime-local" wire:model="custom_pickup_time" class="input-editorial tabular-nums">
                                @error('custom_pickup_time') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        @if($order_type === 'delivery')
                            <div>
                                <label for="delivery_address" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-muted mb-2">Alamat Pengantaran Lengkap *</label>
                                <textarea id="delivery_address" rows="3" wire:model="delivery_address" placeholder="Nama gedung/kantor, jalan, nomor, dan patokan lokasi..." class="input-editorial"></textarea>
                                @error('delivery_address') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        <div>
                            <label for="notes" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-muted mb-2">Catatan Dapur (Opsional)</label>
                            <textarea id="notes" rows="2" wire:model="notes" placeholder="Kuah dipisah, sambal ijo terpisah..." class="input-editorial"></textarea>
                            @error('notes') <p class="text-xs text-marun mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-5 border-t border-garis space-y-2 text-sm">
                        <div class="flex justify-between text-kopi-muted">
                            <span>Jumlah Porsi</span>
                            <span class="tabular-nums text-kopi">{{ $summary['total_portions'] }} porsi</span>
                        </div>
                        <div class="flex justify-between text-kopi-muted">
                            <span>Layanan</span>
                            <span class="text-kopi">{{ \App\Models\Order::TYPES[$order_type] ?? 'Ambil di Tempat' }}</span>
                        </div>
                        <div class="flex items-baseline justify-between pt-3 border-t border-garis">
                            <span class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Total</span>
                            <span class="font-serif text-3xl text-kopi tabular-nums">{{ $summary['formatted_total'] }}</span>
                        </div>
                    </div>

                    <button type="submit" wire:loading.attr="disabled" class="btn-primary w-full cursor-pointer disabled:opacity-60">
                        <span wire:loading.remove wire:target="submitOrder">Buat Pesanan Sekarang</span>
                        <span wire:loading wire:target="submitOrder">Menyimpan Pesanan...</span>
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
