<x-layouts.admin title="Ikhtisar Hari Ini">
    <!-- 1. Executive Welcome Banner -->
    <section class="rounded-2xl bg-[#1A1511] text-gading border border-[#2E251D] p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2.5">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/8 border border-white/10 text-[11px] text-[#DEC08A]">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Operasional Aktif &middot; {{ $settingsService->openingHoursDisplay() }}</span>
            </div>
            <h2 class="font-serif text-3xl xl:text-[2.2rem] text-gading leading-tight">
                {{ $greeting }}, <span class="whitespace-nowrap">{{ auth()->user()?->name ?? 'Pengelola' }}.</span>
            </h2>
            <p class="text-xs sm:text-sm text-gading/65 max-w-xl leading-relaxed">
                Pantau omzet dapur, antrean pesanan pelanggan Google, performa menu andalan, dan kesiapan {{ $activeTablesCount }} meja ({{ $totalSeatsCount }} kursi) secara langsung.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('admin.menu.create') }}" class="px-4 py-2.5 rounded-xl bg-[#C6A266] hover:bg-[#D5B57D] text-[#18130F] text-xs font-bold tracking-wide transition-colors">
                + Tambah Hidangan
            </a>
            <a href="{{ route('admin.orders.index', ['status' => 'new']) }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/16 border border-white/15 text-gading text-xs font-semibold transition-colors">
                Pesanan Baru ({{ $newOrdersCount }})
            </a>
            <a href="{{ route('admin.reservations.index') }}" class="px-4 py-2.5 rounded-xl bg-transparent hover:bg-white/8 border border-white/15 text-gading/85 text-xs font-medium transition-colors">
                Atur Meja
            </a>
            <a x-show="!isNativeAdminApp" href="{{ route('apps.index') }}" class="px-4 py-2.5 rounded-xl bg-white/8 hover:bg-white/14 border border-[#C6A266]/45 text-[#DEC08A] text-xs font-semibold transition-colors">
                Unduh Aplikasi (.APK)
            </a>
        </div>
    </section>

    <!-- 2. Empat Kartu Metrik Eksekutif -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <!-- Omzet Hari Ini -->
        <div class="bg-white rounded-2xl border border-garis/90 p-6 shadow-2xs flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between gap-3">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-kopi-dim">Omzet Hari Ini</p>
                <span class="w-9 h-9 rounded-xl bg-[#F6EFE2] border border-champagne/30 text-champagne-dark inline-flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </span>
            </div>
            <div>
                <p class="font-serif text-3xl xl:text-[2.1rem] font-semibold text-kopi tabular-nums leading-none whitespace-nowrap">
                    Rp{{ number_format($revenueToday, 0, ',', '.') }}
                </p>
                <div class="mt-2.5 flex items-center justify-between gap-2 text-xs">
                    <span class="text-kopi-dim tabular-nums">Total Rp{{ number_format($totalRevenue, 0, ',', '.') }}</span>
                    @if($revenueGrowthPct !== null)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold tabular-nums {{ $revenueGrowthPct >= 0 ? 'bg-grab-soft text-grab' : 'bg-marun/10 text-marun' }}">
                            {{ $revenueGrowthPct >= 0 ? '+' : '' }}{{ $revenueGrowthPct }}%
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Pesanan Hari Ini -->
        <div class="bg-white rounded-2xl border border-garis/90 p-6 shadow-2xs flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between gap-3">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-kopi-dim">Pesanan Masuk</p>
                <span class="w-9 h-9 rounded-xl bg-marun/8 border border-marun/20 text-marun inline-flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                </span>
            </div>
            <div>
                <p class="font-serif text-3xl xl:text-[2.1rem] font-semibold text-kopi tabular-nums leading-none">
                    {{ $ordersTodayCount }}
                    <span class="text-xs font-sans font-normal text-kopi-dim ml-1">hari ini</span>
                </p>
                <div class="mt-2.5 flex flex-wrap items-center justify-between gap-1 text-xs">
                    <span class="text-marun font-semibold tabular-nums whitespace-nowrap">{{ $newOrdersCount }} baru</span>
                    <span class="text-kopi-dim tabular-nums whitespace-nowrap">Rata2 Rp{{ number_format($averageOrderValue, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Reservasi & Ruang Makan -->
        <div class="bg-white rounded-2xl border border-garis/90 p-6 shadow-2xs flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between gap-3">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-kopi-dim">Reservasi &amp; Meja</p>
                <span class="w-9 h-9 rounded-xl bg-grab-soft border border-grab-border text-grab inline-flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                </span>
            </div>
            <div>
                <p class="font-serif text-3xl xl:text-[2.1rem] font-semibold text-kopi tabular-nums leading-none">
                    {{ $reservationsTodayCount }}
                    <span class="text-xs font-sans font-normal text-kopi-dim ml-1">jadwal</span>
                </p>
                <p class="mt-2.5 text-xs text-kopi-muted tabular-nums">
                    {{ $activeTablesCount }}/{{ $totalTablesCount }} meja aktif &middot; {{ $totalSeatsCount }} kursi total
                </p>
            </div>
        </div>

        <!-- Katalog & Pelanggan Google -->
        <div class="bg-white rounded-2xl border border-garis/90 p-6 shadow-2xs flex flex-col justify-between gap-4">
            <div class="flex items-start justify-between gap-3">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-kopi-dim">Menu &amp; Pelanggan</p>
                <span class="w-9 h-9 rounded-xl bg-[#F2EFE9] border border-garis text-kopi inline-flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </span>
            </div>
            <div>
                <p class="font-serif text-3xl xl:text-[2.1rem] font-semibold text-kopi tabular-nums leading-none">
                    {{ $availableMenuCount }}<span class="text-lg text-kopi-dim font-normal">/{{ $totalMenuCount }}</span>
                </p>
                <p class="mt-2.5 text-xs text-kopi-muted tabular-nums">
                    Menu siap &middot; {{ $customersCount }} akun pelanggan Google
                </p>
            </div>
        </div>
    </section>

    <!-- 3. Analitik: Grafik Pendapatan 7 Hari (8 kol) + Top 5 Menu Terlaris (4 kol) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Grafik 7 Hari + Pipeline Status Dapur -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-garis/90 shadow-2xs p-6 flex flex-col justify-between gap-6">
            <div class="flex flex-wrap items-end justify-between gap-4 pb-4 border-b border-garis">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-champagne-dark">Analitik Mingguan</p>
                    <h2 class="font-serif text-2xl sm:text-3xl text-kopi mt-0.5">Pendapatan 7 Hari Terakhir</h2>
                </div>
                <div class="text-right">
                    <p class="text-[11px] text-kopi-dim">Akumulasi 7 Hari</p>
                    <p class="font-serif text-2xl font-semibold text-kopi tabular-nums">Rp{{ number_format($sevenDayRevenue, 0, ',', '.') }}</p>
                </div>
            </div>

            <!-- Bar Chart Responsif Murni -->
            <div class="grid grid-cols-7 gap-2.5 sm:gap-4 items-end h-44 pt-4">
                @foreach($sevenDayChart as $bar)
                    <div class="flex flex-col items-center justify-end h-full gap-2 group">
                        <span class="text-[10px] font-semibold tabular-nums min-h-[14px] {{ $bar['revenue'] > 0 ? ($bar['is_today'] ? 'text-marun' : 'text-kopi') : 'text-kopi-dim/50' }}">
                            {{ $bar['revenue'] > 0 ? number_format((int) round($bar['revenue'] / 1000), 0, ',', '.').'rb' : '—' }}
                        </span>
                        <div class="w-full max-w-[44px] h-28 bg-[#F4F0E8] rounded-xl flex items-end overflow-hidden p-1">
                            <div
                                class="w-full rounded-lg transition-all duration-500 {{ $bar['is_today'] ? 'bg-gradient-to-t from-marun to-[#9A3333]' : ($bar['revenue'] > 0 ? 'bg-[#2C241E] group-hover:bg-champagne-dark' : 'bg-garis') }}"
                                style="height: {{ $bar['height_pct'] }}%"
                                title="{{ $bar['date_short'] }}: {{ $bar['formatted_revenue'] }} ({{ $bar['orders'] }} pesanan)"
                            ></div>
                        </div>
                        <div class="text-center leading-tight">
                            <p class="text-[11px] font-semibold {{ $bar['is_today'] ? 'text-marun' : 'text-kopi' }}">{{ $bar['day_label'] }}</p>
                            <p class="text-[10px] text-kopi-dim tabular-nums hidden sm:block">{{ $bar['date_short'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pipeline Status Dapur -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-garis">
                <a href="{{ route('admin.orders.index', ['status' => 'new']) }}" class="p-3 rounded-xl bg-[#FAF8F4] hover:bg-marun/6 border border-garis transition-colors">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-marun">Baru</p>
                    <p class="font-serif text-2xl font-semibold text-kopi tabular-nums mt-0.5">{{ $newOrdersCount }}</p>
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="p-3 rounded-xl bg-[#FAF8F4] hover:bg-amber-50 border border-garis transition-colors">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-champagne-dark">Diproses</p>
                    <p class="font-serif text-2xl font-semibold text-kopi tabular-nums mt-0.5">{{ $processingOrdersCount }}</p>
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'ready']) }}" class="p-3 rounded-xl bg-[#FAF8F4] hover:bg-grab-soft border border-garis transition-colors">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-grab">Siap Ambil</p>
                    <p class="font-serif text-2xl font-semibold text-kopi tabular-nums mt-0.5">{{ $readyOrdersCount }}</p>
                </a>
                <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" class="p-3 rounded-xl bg-[#FAF8F4] hover:bg-gading border border-garis transition-colors">
                    <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-kopi-dim">Selesai</p>
                    <p class="font-serif text-2xl font-semibold text-kopi tabular-nums mt-0.5">{{ $completedOrdersCount }}</p>
                </a>
            </div>
        </div>

        <!-- Top 5 Menu Terlaris -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-garis/90 shadow-2xs p-6 flex flex-col justify-between gap-5">
            <div class="pb-4 border-b border-garis flex items-end justify-between gap-3">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-champagne-dark">Peringkat Dapur</p>
                    <h2 class="font-serif text-2xl text-kopi mt-0.5">Hidangan Terlaris</h2>
                </div>
                <a href="{{ route('admin.menu.index') }}" class="text-xs font-semibold text-kopi hover:text-marun underline underline-offset-4 decoration-champagne shrink-0">
                    Katalog
                </a>
            </div>

            <div class="space-y-4 flex-1">
                @forelse($topDishes as $rank => $dish)
                    <div class="space-y-1.5">
                        <div class="flex items-baseline justify-between gap-2 text-xs">
                            <p class="font-semibold text-kopi truncate">
                                <span class="text-champagne-dark tabular-nums mr-1.5">0{{ $rank + 1 }}</span>
                                {{ $dish['name'] }}
                            </p>
                            <span class="font-bold text-kopi tabular-nums shrink-0">{{ $dish['qty'] }} porsi</span>
                        </div>
                        <div class="h-1.5 rounded-full bg-[#F2EFE9] overflow-hidden">
                            <div class="h-full rounded-full {{ $rank === 0 ? 'bg-marun' : 'bg-[#B8955A]' }}" style="width: {{ $dish['share_pct'] }}%"></div>
                        </div>
                        <p class="text-[10px] text-kopi-dim tabular-nums">Kontribusi {{ $dish['formatted_revenue'] }}</p>
                    </div>
                @empty
                    <p class="text-sm text-kopi-dim py-10 text-center">Belum ada transaksi hidangan.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. Operasional Harian: Pesanan Terbaru (7 kol) + Monitor 4 Meja & Reservasi (5 kol) -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Pesanan Masuk Terbaru dengan Quick Status -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-garis/90 shadow-2xs overflow-hidden">
            <div class="px-6 py-5 border-b border-garis flex items-end justify-between gap-4">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-champagne-dark">Aktivitas Dapur</p>
                    <h2 class="font-serif text-2xl sm:text-[1.75rem] text-kopi mt-0.5">Pesanan Terbaru</h2>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-kopi hover:text-marun underline underline-offset-4 decoration-champagne whitespace-nowrap shrink-0">
                    Semua Pesanan &rarr;
                </a>
            </div>

            <div class="divide-y divide-garis">
                @forelse($recentOrders as $order)
                    <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-[#FAF8F4] transition-colors">
                        <a href="{{ route('admin.orders.show', $order) }}" class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="font-bold text-marun tabular-nums">{{ $order->order_number }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $order->status === 'new' ? 'bg-marun/10 text-marun' : ($order->status === 'completed' || $order->status === 'ready' ? 'bg-grab-soft text-grab' : 'bg-[#F3EBDD] text-kopi') }}">
                                    {{ $order->status_label }}
                                </span>
                                @if($order->user?->google_id)
                                    <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-semibold">Google</span>
                                @endif
                            </div>
                            <p class="text-sm font-medium text-kopi mt-1 truncate">
                                {{ $order->customer_name }}
                                <span class="text-kopi-dim font-normal">&mdash; {{ $order->type_label }}</span>
                            </p>
                            <p class="text-[11px] text-kopi-dim tabular-nums mt-0.5">
                                {{ $order->total_portions }} porsi &middot; {{ $order->formatted_total }} &middot; {{ $order->created_at->diffForHumans() }}
                            </p>
                        </a>

                        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <select
                                name="status"
                                onchange="this.form.submit()"
                                aria-label="Ubah status {{ $order->order_number }}"
                                class="rounded-lg border border-garis bg-white text-xs font-medium text-kopi px-3 py-1.5 focus:outline-none focus:border-kopi cursor-pointer"
                            >
                                @foreach(\App\Models\Order::STATUSES as $code => $label)
                                    <option value="{{ $code }}" @selected($order->status === $code)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                @empty
                    <p class="px-6 py-12 text-sm text-kopi-dim text-center">Belum ada pesanan masuk.</p>
                @endforelse
            </div>
        </div>

        <!-- Monitor 4 Meja (4 Kursi) & Jadwal Hari Ini -->
        <div class="lg:col-span-5 space-y-6">
            <!-- Status 4 Meja -->
            <div class="bg-white rounded-2xl border border-garis/90 shadow-2xs p-6 space-y-4">
                <div class="flex items-end justify-between gap-3 pb-3 border-b border-garis">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-champagne-dark">Denah Ruang</p>
                        <h2 class="font-serif text-2xl text-kopi mt-0.5">Status 4 Meja</h2>
                    </div>
                    <a href="{{ route('admin.reservations.index') }}#kelola-meja" class="text-xs font-semibold text-kopi hover:text-marun underline underline-offset-4 decoration-champagne shrink-0">
                        Kelola
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    @foreach($tablesOverview as $tbl)
                        <div class="p-3.5 rounded-xl border {{ $tbl['today_bookings'] > 0 ? 'border-champagne/60 bg-[#FAF6EE]' : 'border-garis bg-[#FAF8F4]' }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-serif text-xl font-semibold text-kopi leading-none">{{ $tbl['code'] }}</span>
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $tbl['today_bookings'] > 0 ? 'bg-marun/10 text-marun' : 'bg-grab-soft text-grab' }}">
                                    {{ $tbl['today_bookings'] > 0 ? $tbl['today_bookings'].' sesi' : 'Siap' }}
                                </span>
                            </div>
                            <p class="text-xs font-medium text-kopi mt-1.5 truncate">{{ $tbl['name'] }}</p>
                            <p class="text-[11px] text-kopi-dim tabular-nums mt-0.5">
                                {{ $tbl['capacity'] }} kursi
                                @if($tbl['next_slot'])
                                    &middot; {{ $tbl['next_slot'] }} WIB
                                @endif
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Jadwal Reservasi Hari Ini -->
            <div class="bg-white rounded-2xl border border-garis/90 shadow-2xs overflow-hidden">
                <div class="px-6 py-4 border-b border-garis flex items-end justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.22em] text-champagne-dark">Ruang Makan</p>
                        <h2 class="font-serif text-2xl text-kopi mt-0.5">Jadwal Hari Ini</h2>
                    </div>
                    <a href="{{ route('admin.reservations.index') }}" class="text-xs font-semibold text-kopi hover:text-marun underline underline-offset-4 decoration-champagne whitespace-nowrap shrink-0">
                        Semua
                    </a>
                </div>

                <div class="divide-y divide-garis">
                    @forelse($todayReservations as $rsv)
                        <div class="px-6 py-4 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="font-bold text-marun tabular-nums">{{ $rsv->time_slot }} WIB</span>
                                    <span class="text-garis-kuat">&middot;</span>
                                    <span class="text-[11px] font-semibold text-kopi-muted">{{ $rsv->table?->code ?? '-' }}</span>
                                </div>
                                <p class="text-sm font-medium text-kopi mt-1 truncate">{{ $rsv->customer_name }}</p>
                                <p class="text-xs text-kopi-dim tabular-nums mt-0.5">{{ $rsv->guest_count }} tamu &middot; {{ $rsv->booking_code }}</p>
                            </div>
                            <span class="text-[10px] font-semibold uppercase tracking-[0.16em] px-2.5 py-1 rounded-full bg-grab-soft text-grab shrink-0">
                                {{ $rsv->status_label }}
                            </span>
                        </div>
                    @empty
                        <p class="px-6 py-10 text-sm text-kopi-dim text-center">Belum ada reservasi meja hari ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</x-layouts.admin>
