<x-layouts.admin :title="'Pesanan '.$order->order_number">
    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-garis">
        <a href="{{ route('admin.orders.index') }}" class="text-[11px] uppercase tracking-[0.2em] text-kopi-muted hover:text-kopi transition-colors">
            &larr; Kembali ke Daftar Pesanan
        </a>
        <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener" class="btn-outline py-2 px-5 text-xs">
            Ringkasan di WhatsApp &nearr;
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 panel-editorial p-6 sm:p-9 space-y-6">
            <div class="border-b border-garis pb-5 flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Rincian Hidangan</p>
                    <h2 class="font-serif text-3xl text-kopi mt-1 tabular-nums">{{ $order->order_number }}</h2>
                </div>
                <span class="px-3 py-1 border border-champagne/70 bg-gading text-[10px] uppercase tracking-[0.2em] text-kopi">
                    {{ $order->status_label }}
                </span>
            </div>

            <div class="divide-y divide-garis">
                @foreach($order->items as $item)
                    <div class="py-4 flex items-center justify-between text-sm">
                        <div>
                            <p class="text-kopi font-medium">{{ $item->item_name }}</p>
                            <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $item->formatted_unit_price }} &times; {{ $item->quantity }}</p>
                        </div>
                        <span class="text-kopi font-medium tabular-nums">{{ $item->formatted_subtotal }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-5 border-t border-garis flex items-baseline justify-between">
                <span class="text-[11px] uppercase tracking-[0.22em] text-kopi-muted">Total ({{ $order->total_portions }} porsi)</span>
                <span class="font-serif text-3xl text-kopi tabular-nums">{{ $order->formatted_total }}</span>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <div class="panel-editorial p-6 sm:p-7 space-y-5 text-sm">
                <p class="eyebrow border-b border-garis pb-3">Informasi Pemesan</p>
                <dl class="space-y-3.5">
                    <div><dt class="text-[11px] uppercase tracking-[0.18em] text-kopi-dim">Nama</dt><dd class="text-kopi font-medium mt-0.5">{{ $order->customer_name }}</dd></div>
                    <div><dt class="text-[11px] uppercase tracking-[0.18em] text-kopi-dim">Nomor WhatsApp</dt><dd class="text-kopi tabular-nums mt-0.5">{{ $order->whatsapp_number }}</dd></div>
                    <div><dt class="text-[11px] uppercase tracking-[0.18em] text-kopi-dim">Jenis Layanan</dt><dd class="text-kopi mt-0.5">{{ $order->type_label }}</dd></div>
                    <div><dt class="text-[11px] uppercase tracking-[0.18em] text-kopi-dim">Waktu Ambil / Kirim</dt><dd class="text-kopi mt-0.5">{{ $order->pickup_time }}</dd></div>
                    @if($order->delivery_address)
                        <div><dt class="text-[11px] uppercase tracking-[0.18em] text-kopi-dim">Alamat Pengantaran</dt><dd class="text-kopi mt-0.5 leading-relaxed">{{ $order->delivery_address }}</dd></div>
                    @endif
                    @if($order->notes)
                        <div><dt class="text-[11px] uppercase tracking-[0.18em] text-kopi-dim">Catatan Dapur</dt><dd class="text-kopi-muted mt-0.5 leading-relaxed">{{ $order->notes }}</dd></div>
                    @endif
                </dl>
            </div>

            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="panel-editorial p-6 sm:p-7 space-y-4">
                @csrf
                @method('PATCH')
                <label for="status" class="block eyebrow">Perbarui Status Pesanan</label>
                <select id="status" name="status" class="input-editorial">
                    @foreach(\App\Models\Order::STATUSES as $code => $label)
                        <option value="{{ $code }}" @selected($order->status === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-ink w-full py-2.5 text-xs cursor-pointer">Simpan Status</button>
            </form>
        </div>
    </div>
</x-layouts.admin>
