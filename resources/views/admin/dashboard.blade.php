<x-layouts.admin title="Ikhtisar Hari Ini">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="card-luxury p-6 space-y-2">
            <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Pesanan Hari Ini</p>
            <p class="font-serif text-4xl text-kopi tabular-nums">{{ $ordersTodayCount }}</p>
            <p class="text-xs text-marun font-medium tabular-nums">{{ $newOrdersCount }} menunggu diproses</p>
        </div>

        <div class="card-luxury p-6 space-y-2">
            <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Pendapatan Hari Ini</p>
            <p class="font-serif text-4xl text-marun tabular-nums">Rp{{ number_format($revenueToday, 0, ',', '.') }}</p>
            <p class="text-xs text-kopi-dim tabular-nums">Kumulatif: Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>

        <div class="card-luxury p-6 space-y-2">
            <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Reservasi Hari Ini</p>
            <p class="font-serif text-4xl text-kopi tabular-nums">{{ $reservationsTodayCount }}</p>
            <p class="text-xs text-kopi-muted tabular-nums">{{ $activeTablesCount }}/{{ $totalTablesCount }} meja aktif</p>
        </div>

        <div class="card-luxury p-6 space-y-2">
            <p class="text-[11px] uppercase tracking-[0.22em] text-kopi-dim">Menu Aktif</p>
            <p class="font-serif text-4xl text-kopi tabular-nums">{{ $availableMenuCount }}</p>
            <p class="text-xs text-kopi-muted">Hidangan siap dipesan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <section class="lg:col-span-7 card-luxury overflow-hidden">
            <div class="px-6 py-4 border-b border-garis flex items-center justify-between">
                <div>
                    <p class="eyebrow">Aktivitas Dapur</p>
                    <h2 class="font-serif text-2xl text-kopi mt-0.5">Pesanan Terbaru</h2>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs uppercase tracking-[0.18em] text-marun font-medium hover:underline">
                    Semua Pesanan &rarr;
                </a>
            </div>

            <div class="divide-y divide-garis">
                @forelse($recentOrders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-gading transition-colors">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2.5">
                                <span class="text-xs font-semibold text-marun tabular-nums">{{ $order->order_number }}</span>
                                <span class="text-[10px] uppercase tracking-[0.16em] px-2 py-0.5 rounded bg-krem text-kopi-muted">
                                    {{ $order->status_label }}
                                </span>
                            </div>
                            <p class="text-sm text-kopi mt-1 truncate">
                                {{ $order->customer_name }} · <span class="text-kopi-muted">{{ $order->type_label }}</span>
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm font-semibold text-kopi tabular-nums">{{ $order->formatted_total }}</p>
                            <p class="text-[11px] text-kopi-dim tabular-nums">{{ $order->total_portions }} porsi</p>
                        </div>
                    </a>
                @empty
                    <p class="px-6 py-10 text-sm text-kopi-dim text-center">Belum ada pesanan masuk.</p>
                @endforelse
            </div>
        </section>

        <section class="lg:col-span-5 card-luxury overflow-hidden">
            <div class="px-6 py-4 border-b border-garis flex items-center justify-between">
                <div>
                    <p class="eyebrow">Ruang Makan</p>
                    <h2 class="font-serif text-2xl text-kopi mt-0.5">Jadwal Hari Ini</h2>
                </div>
                <a href="{{ route('admin.reservations.index') }}" class="text-xs uppercase tracking-[0.18em] text-marun font-medium hover:underline">
                    Kelola &rarr;
                </a>
            </div>

            <div class="divide-y divide-garis">
                @forelse($todayReservations as $rsv)
                    <div class="px-6 py-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-marun tabular-nums">{{ $rsv->time_slot }} WIB</span>
                                <span class="text-[10px] uppercase tracking-[0.16em] px-2 py-0.5 rounded bg-krem text-kopi-muted">
                                    {{ $rsv->table?->code ?? '-' }}
                                </span>
                            </div>
                            <p class="text-sm text-kopi font-medium mt-1 truncate">{{ $rsv->customer_name }}</p>
                            <p class="text-xs text-kopi-dim tabular-nums">{{ $rsv->guest_count }} tamu · {{ $rsv->booking_code }}</p>
                        </div>
                        <span class="text-[10px] uppercase tracking-[0.16em] px-2.5 py-1 rounded bg-gading border border-garis text-kopi-muted shrink-0">
                            {{ $rsv->status_label }}
                        </span>
                    </div>
                @empty
                    <p class="px-6 py-10 text-sm text-kopi-dim text-center">Belum ada reservasi meja hari ini.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.admin>
