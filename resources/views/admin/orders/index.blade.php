<x-layouts.admin title="Kelola Pesanan">
    <!-- Tab Status Bergaris Bawah Editorial -->
    <div class="border-b border-garis flex flex-wrap items-center gap-x-7 gap-y-2">
        <a
            href="{{ route('admin.orders.index') }}"
            class="pb-3.5 text-[11px] uppercase tracking-[0.2em] border-b-2 transition-colors {{ ! request()->filled('status') ? 'border-marun text-kopi font-medium' : 'border-transparent text-kopi-dim hover:text-kopi' }}"
        >
            Semua
        </a>
        @foreach(\App\Models\Order::STATUSES as $code => $label)
            <a
                href="{{ route('admin.orders.index', ['status' => $code]) }}"
                class="pb-3.5 text-[11px] uppercase tracking-[0.2em] border-b-2 transition-colors {{ request('status') === $code ? 'border-marun text-kopi font-medium' : 'border-transparent text-kopi-dim hover:text-kopi' }}"
            >
                {{ $label }}
                <span class="tabular-nums ml-1 {{ request('status') === $code ? 'text-marun' : 'text-kopi-dim' }}">({{ $statusCounts[$code] ?? 0 }})</span>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-3">
        @if(request()->filled('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor pesanan, nama, atau WhatsApp..." class="input-editorial max-w-sm py-2 text-sm">
        <button type="submit" class="btn-outline py-2 px-5 text-xs cursor-pointer">Cari</button>
        @if(request()->filled('q'))
            <a href="{{ route('admin.orders.index', request()->only('status')) }}" class="text-xs uppercase tracking-[0.16em] text-kopi-dim hover:text-marun ml-1">Reset</a>
        @endif
    </form>

    <!-- Tampilan Kartu Mobile (Optimal di Aplikasi Android Admin) -->
    <div class="md:hidden space-y-3">
        @forelse($orders as $order)
            <div class="bg-white rounded-2xl border border-garis p-4 space-y-3 shadow-2xs">
                <div class="flex items-start justify-between gap-2">
                    <a href="{{ route('admin.orders.show', $order) }}" class="min-w-0">
                        <p class="text-sm font-bold text-marun tabular-nums">{{ $order->order_number }}</p>
                        <p class="text-[11px] text-kopi-dim tabular-nums mt-0.5">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                    </a>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold {{ $order->status === 'new' ? 'bg-marun/12 text-marun' : ($order->status === 'ready' || $order->status === 'completed' ? 'bg-grab-soft text-grab' : 'bg-[#F3EBDD] text-kopi') }}">
                        {{ $order->status_label }}
                    </span>
                </div>

                <div class="text-xs space-y-0.5 border-t border-garis pt-2.5">
                    <p class="font-semibold text-kopi">{{ $order->customer_name }} <span class="font-normal text-kopi-dim">&middot; {{ $order->whatsapp_number }}</span></p>
                    <p class="text-kopi-muted">{{ $order->type_label }} &middot; {{ $order->pickup_time }}</p>
                    <p class="font-semibold text-kopi tabular-nums pt-0.5">{{ $order->formatted_total }} <span class="font-normal text-kopi-dim">({{ $order->total_portions }} porsi)</span></p>
                </div>

                <div class="flex items-center justify-between gap-2 pt-2 border-t border-garis">
                    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex-1">
                        @csrf
                        @method('PATCH')
                        <select name="status" onchange="this.form.submit()" aria-label="Ubah status pesanan {{ $order->order_number }}" class="w-full rounded-lg bg-gading border border-garis focus:border-kopi text-xs font-medium text-kopi px-3 py-2">
                            @foreach(\App\Models\Order::STATUSES as $code => $label)
                                <option value="{{ $code }}" @selected($order->status === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                    <a href="{{ route('admin.orders.show', $order) }}" class="px-3.5 py-2 rounded-lg border border-garis-kuat text-xs font-semibold text-kopi hover:border-kopi shrink-0">
                        Rincian &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-garis px-5 py-10 text-center text-sm text-kopi-dim">
                Tidak ada pesanan yang cocok.
            </div>
        @endforelse
    </div>

    <!-- Tampilan Tabel Desktop -->
    <div class="hidden md:block panel-editorial overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-garis bg-gading/80 text-[10px] uppercase tracking-[0.22em] text-kopi-dim">
                <tr>
                    <th class="px-5 py-3.5 font-medium">Nomor &amp; Waktu</th>
                    <th class="px-5 py-3.5 font-medium">Pemesan</th>
                    <th class="px-5 py-3.5 font-medium">Layanan</th>
                    <th class="px-5 py-3.5 font-medium">Total</th>
                    <th class="px-5 py-3.5 font-medium">Status</th>
                    <th class="px-5 py-3.5 font-medium text-right">Rincian</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis">
                @forelse($orders as $order)
                    <tr class="hover:bg-gading/60 transition-colors">
                        <td class="px-5 py-4 whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-marun hover:underline tabular-nums">{{ $order->order_number }}</a>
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
                            <p class="text-kopi font-medium tabular-nums">{{ $order->formatted_total }}</p>
                            <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $order->total_portions }} porsi</p>
                        </td>
                        <td class="px-5 py-4">
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" aria-label="Ubah status pesanan {{ $order->order_number }}" class="bg-gading border border-garis focus:border-kopi text-xs text-kopi px-3 py-1.5">
                                    @foreach(\App\Models\Order::STATUSES as $code => $label)
                                        <option value="{{ $code }}" @selected($order->status === $code)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.orders.show', $order) }}" class="text-xs text-kopi underline underline-offset-4 decoration-champagne hover:text-marun">Rincian &rarr;</a>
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
