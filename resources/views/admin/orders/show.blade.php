<x-layouts.admin :title="'Pesanan '.$order->order_number">
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('admin.orders.index') }}" class="text-xs uppercase tracking-[0.2em] text-kopi-muted hover:text-marun">
            &larr; Kembali ke Daftar Pesanan
        </a>
        <a href="{{ $whatsAppUrl }}" target="_blank" rel="noopener" class="btn-outline py-2 px-4 text-xs">
            Buka Ringkasan di WhatsApp &nearr;
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 card-luxury p-6 sm:p-8 space-y-6">
            <div class="border-b border-garis pb-4 flex items-center justify-between">
                <div>
                    <p class="eyebrow">Rincian Hidangan</p>
                    <h2 class="font-serif text-3xl text-kopi mt-1 tabular-nums">{{ $order->order_number }}</h2>
                </div>
                <span class="px-3 py-1 rounded bg-krem border border-champagne/50 text-xs uppercase tracking-[0.18em] text-marun font-medium">
                    {{ $order->status_label }}
                </span>
            </div>

            <div class="divide-y divide-garis">
                @foreach($order->items as $item)
                    <div class="py-3.5 flex items-center justify-between text-sm">
                        <div>
                            <p class="text-kopi font-medium">{{ $item->item_name }}</p>
                            <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $item->formatted_unit_price }} × {{ $item->quantity }}</p>
                        </div>
                        <span class="text-kopi font-semibold tabular-nums">{{ $item->formatted_subtotal }}</span>
                    </div>
                @endforeach
            </div>

            <div class="pt-4 border-t border-garis flex items-baseline justify-between">
                <span class="text-xs uppercase tracking-[0.22em] text-kopi-muted">Total ({{ $order->total_portions }} porsi)</span>
                <span class="font-serif text-3xl font-semibold text-marun tabular-nums">{{ $order->formatted_total }}</span>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-6">
            <div class="card-luxury p-6 space-y-4 text-sm">
                <p class="eyebrow">Informasi Pemesan</p>
                <div class="space-y-3">
                    <div><p class="text-xs text-kopi-dim">Nama</p><p class="text-kopi font-medium mt-0.5">{{ $order->customer_name }}</p></div>
                    <div><p class="text-xs text-kopi-dim">Nomor WhatsApp</p><p class="text-kopi tabular-nums mt-0.5">{{ $order->whatsapp_number }}</p></div>
                    <div><p class="text-xs text-kopi-dim">Jenis Layanan</p><p class="text-kopi mt-0.5">{{ $order->type_label }}</p></div>
                    <div><p class="text-xs text-kopi-dim">Waktu Ambil / Kirim</p><p class="text-kopi mt-0.5">{{ $order->pickup_time }}</p></div>
                    @if($order->delivery_address)
                        <div><p class="text-xs text-kopi-dim">Alamat Pengantaran</p><p class="text-kopi mt-0.5 leading-relaxed">{{ $order->delivery_address }}</p></div>
                    @endif
                    @if($order->notes)
                        <div><p class="text-xs text-kopi-dim">Catatan Dapur</p><p class="text-kopi-muted mt-0.5 leading-relaxed">{{ $order->notes }}</p></div>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="card-luxury p-6 space-y-4">
                @csrf
                @method('PATCH')
                <label for="status" class="block eyebrow">Perbarui Status Pesanan</label>
                <select id="status" name="status" class="input-editorial">
                    @foreach(\App\Models\Order::STATUSES as $code => $label)
                        <option value="{{ $code }}" @selected($order->status === $code)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary w-full py-2.5 text-xs cursor-pointer">Simpan Status</button>
            </form>
        </div>
    </div>
</x-layouts.admin>
