<x-layouts.admin title="Kelola Pesanan">
    <div class="flex flex-wrap items-center gap-2">
        <a
            href="{{ route('admin.orders.index') }}"
            class="px-4 py-2 rounded-lg border text-xs uppercase tracking-[0.18em] transition-colors {{ ! request()->filled('status') ? 'bg-marun border-marun text-gading' : 'bg-white border-garis text-kopi-muted hover:border-champagne' }}"
        >
            Semua
        </a>
        @foreach(\App\Models\Order::STATUSES as $code => $label)
            <a
                href="{{ route('admin.orders.index', ['status' => $code]) }}"
                class="px-4 py-2 rounded-lg border text-xs uppercase tracking-[0.18em] transition-colors {{ request('status') === $code ? 'bg-marun border-marun text-gading' : 'bg-white border-garis text-kopi-muted hover:border-champagne' }}"
            >
                {{ $label }}
                <span class="tabular-nums ml-1 {{ request('status') === $code ? 'text-gading/80' : 'text-champagne-dark' }}">({{ $statusCounts[$code] ?? 0 }})</span>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-3">
        @if(request()->filled('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor pesanan, nama, atau WhatsApp..." class="input-editorial max-w-sm py-2.5 text-sm">
        <button type="submit" class="btn-outline py-2.5 px-4 text-xs cursor-pointer">Cari</button>
        @if(request()->filled('q'))
            <a href="{{ route('admin.orders.index', request()->only('status')) }}" class="text-xs text-kopi-dim hover:text-marun">Reset</a>
        @endif
    </form>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-garis bg-gading text-[11px] uppercase tracking-[0.2em] text-kopi-dim">
                <tr>
                    <th class="px-5 py-3.5">Nomor &amp; Waktu</th>
                    <th class="px-5 py-3.5">Pemesan</th>
                    <th class="px-5 py-3.5">Layanan</th>
                    <th class="px-5 py-3.5">Total</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Rincian</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis">
                @forelse($orders as $order)
                    <tr class="hover:bg-gading/70 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-marun hover:underline tabular-nums">{{ $order->order_number }}</a>
                            <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-kopi font-medium">{{ $order->customer_name }}</p>
                            <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $order->whatsapp_number }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="text-kopi-muted">{{ $order->type_label }}</p>
                            <p class="text-xs text-kopi-dim mt-0.5">{{ $order->pickup_time }}</p>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap">
                            <p class="text-kopi font-semibold tabular-nums">{{ $order->formatted_total }}</p>
                            <p class="text-xs text-kopi-dim tabular-nums">{{ $order->total_portions }} porsi</p>
                        </td>
                        <td class="px-5 py-4">
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" aria-label="Ubah status pesanan {{ $order->order_number }}" class="bg-gading border border-garis focus:border-champagne rounded-md text-xs text-kopi px-2.5 py-1.5">
                                    @foreach(\App\Models\Order::STATUSES as $code => $label)
                                        <option value="{{ $code }}" @selected($order->status === $code)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs uppercase tracking-[0.16em] text-marun font-medium hover:underline">Detail &rarr;</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center text-kopi-dim">Tidak ada pesanan yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
        <div>{{ $orders->links() }}</div>
    @endif
</x-layouts.admin>
