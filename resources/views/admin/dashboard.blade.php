<x-layouts.admin title="Ikhtisar Hari Ini">
    <!-- Strip Metrik Tunggal Bergaris Arsitektural -->
    <section class="border-y border-garis bg-kertas grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-garis">
        <div class="p-6 flex flex-col justify-between gap-3">
            <p class="eyebrow">Pesanan Hari Ini</p>
            <p class="font-serif text-3xl xl:text-[2.2rem] text-kopi tabular-nums leading-none">{{ $ordersTodayCount }}</p>
            <p class="text-xs text-marun tabular-nums">{{ $newOrdersCount }} menunggu diproses</p>
        </div>

        <div class="p-6 flex flex-col justify-between gap-3">
            <p class="eyebrow">Omzet Hari Ini</p>
            <p class="font-serif text-3xl xl:text-[2.2rem] text-kopi tabular-nums leading-none whitespace-nowrap">Rp{{ number_format($revenueToday, 0, ',', '.') }}</p>
            <p class="text-xs text-kopi-dim tabular-nums">Kumulatif Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>

        <div class="p-6 flex flex-col justify-between gap-3">
            <p class="eyebrow">Reservasi</p>
            <p class="font-serif text-3xl xl:text-[2.2rem] text-kopi tabular-nums leading-none">{{ $reservationsTodayCount }}</p>
            <p class="text-xs text-kopi-muted tabular-nums">{{ $activeTablesCount }}/{{ $totalTablesCount }} meja aktif</p>
        </div>

        <div class="p-6 flex flex-col justify-between gap-3">
            <p class="eyebrow">Menu Aktif</p>
            <p class="font-serif text-3xl xl:text-[2.2rem] text-kopi tabular-nums leading-none">{{ $availableMenuCount }}</p>
            <p class="text-xs text-kopi-muted">Hidangan siap dipesan</p>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <section class="lg:col-span-7 panel-editorial">
            <div class="px-6 py-5 border-b border-garis flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Aktivitas Dapur</p>
                    <h2 class="font-serif text-2xl sm:text-[1.75rem] text-kopi mt-1 whitespace-nowrap">Pesanan Terbaru</h2>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="link-editorial whitespace-nowrap shrink-0">
                    Semua Pesanan
                </a>
            </div>

            <div class="divide-y divide-garis">
                @forelse($recentOrders as $order)
                    <a href="{{ route('admin.orders.show', $order) }}" class="px-6 py-4 flex items-center justify-between gap-4 hover:bg-gading/70 transition-colors">
                        <div class="min-w-0">
                            <div class="flex items-center gap-3 text-xs">
                                <span class="font-medium text-marun tabular-nums tracking-wide">{{ $order->order_number }}</span>
                                <span class="text-garis-kuat">&middot;</span>
                                <span class="text-[11px] uppercase tracking-[0.16em] text-kopi-dim">
                                    {{ $order->status_label }}
                                </span>
                            </div>
                            <p class="text-sm text-kopi mt-1 truncate">
                                {{ $order->customer_name }} <span class="text-kopi-dim">&mdash; {{ $order->type_label }}</span>
                            </p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm font-medium text-kopi tabular-nums">{{ $order->formatted_total }}</p>
                            <p class="text-[11px] text-kopi-dim tabular-nums mt-0.5">{{ $order->total_portions }} porsi</p>
                        </div>
                    </a>
                @empty
                    <p class="px-6 py-12 text-sm text-kopi-dim text-center">Belum ada pesanan masuk.</p>
                @endforelse
            </div>
        </section>

        <section class="lg:col-span-5 panel-editorial">
            <div class="px-6 py-5 border-b border-garis flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Ruang Makan</p>
                    <h2 class="font-serif text-2xl sm:text-[1.75rem] text-kopi mt-1 whitespace-nowrap">Jadwal Hari Ini</h2>
                </div>
                <a href="{{ route('admin.reservations.index') }}" class="link-editorial whitespace-nowrap shrink-0">
                    Kelola
                </a>
            </div>

            <div class="divide-y divide-garis">
                @forelse($todayReservations as $rsv)
                    <div class="px-6 py-4 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2.5 text-xs">
                                <span class="font-medium text-marun tabular-nums">{{ $rsv->time_slot }} WIB</span>
                                <span class="text-garis-kuat">&middot;</span>
                                <span class="text-[11px] uppercase tracking-[0.16em] text-kopi-muted">
                                    {{ $rsv->table?->code ?? '-' }}
                                </span>
                            </div>
                            <p class="text-sm text-kopi mt-1 truncate">{{ $rsv->customer_name }}</p>
                            <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $rsv->guest_count }} tamu &middot; {{ $rsv->booking_code }}</p>
                        </div>
                        <span class="text-[10px] uppercase tracking-[0.18em] px-2.5 py-1 border border-garis bg-gading text-kopi-muted shrink-0">
                            {{ $rsv->status_label }}
                        </span>
                    </div>
                @empty
                    <p class="px-6 py-12 text-sm text-kopi-dim text-center">Belum ada reservasi meja hari ini.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-layouts.admin>
