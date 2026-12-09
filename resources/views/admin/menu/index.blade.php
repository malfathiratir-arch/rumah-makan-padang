<x-layouts.admin title="Kelola Daftar Menu">
    @php
        $visibleIds = $menuItems->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
    @endphp

    <div
        class="space-y-6"
        x-data="kapauMenuManager({
            visibleIds: @js($visibleIds),
            totalMenuCount: {{ (int) $totalMenuCount }}
        })"
    >
        <!-- Form Aksi Massal Terpisah (Bebas Nested Form) -->
        <form x-ref="bulkForm" method="POST" action="{{ route('admin.menu.bulk.action') }}" class="hidden">
            @csrf
            <input type="hidden" name="action" x-model="bulkActionName">
            <template x-for="id in selectedIds" :key="id">
                <input type="hidden" name="ids[]" :value="id">
            </template>
        </form>

        <!-- Bilah Saring & Aksi Atas -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 pb-6 border-b border-garis">
            <form method="GET" action="{{ route('admin.menu.index') }}" class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 flex-1">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama hidangan..." class="input-editorial w-full sm:w-56 py-2 text-sm">
                <select name="category_id" class="input-editorial w-full sm:w-44 py-2 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-outline py-2 px-4 text-xs whitespace-nowrap shrink-0 cursor-pointer">Saring</button>
                @if(request()->filled('q') || request()->filled('category_id'))
                    <a href="{{ route('admin.menu.index') }}" class="text-xs uppercase tracking-[0.16em] text-kopi-dim hover:text-marun ml-1 whitespace-nowrap">Reset</a>
                @endif
            </form>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @if($totalMenuCount > 0)
                    <button
                        type="button"
                        x-on:click="deleteAllMenus()"
                        class="px-4 py-2.5 rounded-xl border border-marun/35 bg-marun/6 hover:bg-marun hover:text-gading text-marun text-xs font-semibold whitespace-nowrap cursor-pointer transition-colors"
                    >
                        Hapus Semua ({{ $totalMenuCount }})
                    </button>
                @endif
                <a href="{{ route('admin.menu.create') }}" class="px-5 py-2.5 rounded-xl bg-[#18130F] hover:bg-[#2C221A] text-gading text-xs font-semibold whitespace-nowrap transition-colors">
                    + Tambah Hidangan
                </a>
            </div>
        </div>

        <!-- Bilah Pilih Semua & Aksi Massal -->
        @if($menuItems->isNotEmpty())
            <div class="flex flex-wrap items-center justify-between gap-3">
                <label class="inline-flex items-center gap-2.5 text-xs font-medium text-kopi cursor-pointer select-none">
                    <input
                        type="checkbox"
                        :checked="allSelected"
                        x-on:change="toggleAll()"
                        class="w-4 h-4 accent-marun rounded cursor-pointer"
                    >
                    <span>Pilih Semua di Halaman Ini (<span class="tabular-nums">{{ $menuItems->count() }}</span>)</span>
                </label>
                <span class="text-xs text-kopi-dim tabular-nums">
                    Total katalog: {{ $totalMenuCount }} hidangan
                </span>
            </div>
        @endif

        <!-- Panel Aksi Massal Saat Ada Item Dipilih -->
        <div
            x-show="selectedIds.length > 0"
            x-cloak
            x-transition.opacity.duration.150ms
            class="sticky top-20 z-20 rounded-2xl bg-[#18130F] text-gading border border-[#C6A266]/55 shadow-lg px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3"
        >
            <div class="flex items-center gap-3 text-xs">
                <span class="px-2.5 py-1 rounded-full bg-[#C6A266] text-[#18130F] font-bold tabular-nums" x-text="selectedIds.length + ' dipilih'"></span>
                <button type="button" x-on:click="clearSelection()" class="text-gading/70 hover:text-gading underline underline-offset-4 cursor-pointer">
                    Batal pilih
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2 text-xs">
                <button
                    type="button"
                    x-on:click="submitSelected('mark_available')"
                    class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/16 border border-white/15 text-gading font-medium cursor-pointer transition-colors"
                >
                    Tandai Tersedia
                </button>
                <button
                    type="button"
                    x-on:click="submitSelected('mark_unavailable')"
                    class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/16 border border-white/15 text-gading font-medium cursor-pointer transition-colors"
                >
                    Tandai Habis
                </button>
                <button
                    type="button"
                    x-on:click="deleteSelected()"
                    class="px-4 py-2 rounded-xl bg-marun hover:bg-[#8A2626] text-gading font-bold cursor-pointer transition-colors"
                >
                    Hapus Terpilih (<span x-text="selectedIds.length"></span>)
                </button>
            </div>
        </div>

        <!-- Tampilan Kartu Mobile (Nyaman di KAPAU99.apk HP) -->
        <div class="md:hidden space-y-3">
            @forelse($menuItems as $item)
                <div
                    class="bg-white rounded-2xl border p-4 space-y-3 shadow-2xs transition-colors"
                    :class="isSelected({{ $item->id }}) ? 'border-marun bg-[#FFFBF9]' : 'border-garis'"
                >
                    <div class="flex items-start gap-3">
                        <input
                            type="checkbox"
                            :checked="isSelected({{ $item->id }})"
                            x-on:change="toggleItem({{ $item->id }})"
                            aria-label="Pilih {{ $item->name }}"
                            class="w-4 h-4 mt-1 accent-marun rounded shrink-0 cursor-pointer"
                        >
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-16 h-14 rounded-xl object-cover bg-krem border border-garis shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="font-serif text-lg text-kopi leading-snug">{{ $item->name }}</p>
                            <p class="text-[11px] text-kopi-dim mt-0.5">{{ $item->category?->name }} &middot; <strong class="text-kopi tabular-nums">{{ $item->formatted_price }}</strong></p>
                            @if($item->is_signature || $item->is_spicy)
                                <p class="text-[11px] italic text-kopi-muted mt-0.5">
                                    {{ collect([$item->is_signature ? 'Andalan' : null, $item->is_spicy ? $item->spice_label : null])->filter()->implode(' · ') }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-garis text-xs">
                        <form method="POST" action="{{ route('admin.menu.toggle', $item) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="px-3 py-1.5 rounded-lg text-[10px] font-semibold uppercase tracking-[0.16em] border cursor-pointer {{ $item->is_available ? 'border-champagne/70 bg-gading text-kopi' : 'border-garis bg-krem text-kopi-dim' }}"
                            >
                                {{ $item->is_available ? 'Tersedia' : 'Habis' }}
                            </button>
                        </form>

                        <div class="inline-flex items-center gap-3">
                            <a href="{{ route('admin.menu.edit', $item) }}" class="px-3 py-1.5 rounded-lg border border-garis-kuat text-kopi font-medium">Ubah</a>
                            <form method="POST" action="{{ route('admin.menu.destroy', $item) }}" onsubmit="return confirm('Hapus hidangan {{ addslashes($item->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1.5 text-marun font-medium cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-garis px-5 py-12 text-center space-y-3">
                    <p class="text-sm text-kopi-dim">Belum ada hidangan di daftar menu.</p>
                    <a href="{{ route('admin.menu.create') }}" class="inline-block px-5 py-2.5 rounded-xl bg-[#18130F] text-gading text-xs font-semibold">
                        + Tambah Hidangan Sekarang
                    </a>
                </div>
            @endforelse
        </div>

        <!-- Tampilan Tabel Desktop -->
        <div class="hidden md:block panel-editorial overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-garis bg-gading/80 text-[10px] uppercase tracking-[0.22em] text-kopi-dim">
                    <tr>
                        <th class="pl-5 pr-2 py-3.5 w-10">
                            <input
                                type="checkbox"
                                :checked="allSelected"
                                x-on:change="toggleAll()"
                                aria-label="Pilih semua hidangan"
                                class="w-4 h-4 accent-marun rounded cursor-pointer"
                            >
                        </th>
                        <th class="px-4 py-3.5 font-medium min-w-[260px]">Hidangan</th>
                        <th class="px-4 py-3.5 font-medium whitespace-nowrap">Kategori</th>
                        <th class="px-4 py-3.5 font-medium whitespace-nowrap">Harga</th>
                        <th class="px-4 py-3.5 font-medium">Catatan</th>
                        <th class="px-4 py-3.5 font-medium whitespace-nowrap">Status</th>
                        <th class="px-5 py-3.5 font-medium text-right whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-garis">
                    @forelse($menuItems as $item)
                        <tr
                            class="transition-colors"
                            :class="isSelected({{ $item->id }}) ? 'bg-[#FFF9F4]' : 'hover:bg-gading/60'"
                        >
                            <td class="pl-5 pr-2 py-4">
                                <input
                                    type="checkbox"
                                    :checked="isSelected({{ $item->id }})"
                                    x-on:change="toggleItem({{ $item->id }})"
                                    aria-label="Pilih {{ $item->name }}"
                                    class="w-4 h-4 accent-marun rounded cursor-pointer"
                                >
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-14 h-11 rounded-lg object-cover bg-krem border border-garis shrink-0">
                                    <div class="min-w-0">
                                        <p class="font-serif text-[1.1rem] text-kopi leading-snug">{{ $item->name }}</p>
                                        @if($item->subtitle)
                                            <p class="text-xs text-kopi-dim mt-0.5 line-clamp-1">{{ $item->subtitle }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-kopi-muted whitespace-nowrap text-xs">{{ $item->category?->name }}</td>
                            <td class="px-4 py-4 text-kopi font-medium tabular-nums whitespace-nowrap">{{ $item->formatted_price }}</td>
                            <td class="px-4 py-4 text-xs">
                                @php
                                    $tags = [];
                                    if ($item->is_signature) $tags[] = 'Andalan';
                                    if ($item->is_spicy) $tags[] = $item->spice_label;
                                @endphp
                                @if(count($tags))
                                    <span class="italic text-kopi-muted">{{ implode(' · ', $tags) }}</span>
                                @else
                                    <span class="text-kopi-dim">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.menu.toggle', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="px-3 py-1 rounded-lg text-[10px] uppercase tracking-[0.18em] border cursor-pointer transition-colors {{ $item->is_available ? 'border-champagne/70 bg-gading text-kopi hover:border-kopi' : 'border-garis bg-krem text-kopi-dim' }}"
                                    >
                                        {{ $item->is_available ? 'Tersedia' : 'Habis' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-3.5 text-xs">
                                    <a href="{{ route('admin.menu.edit', $item) }}" class="text-kopi underline underline-offset-4 decoration-champagne hover:text-marun">Ubah</a>
                                    <form method="POST" action="{{ route('admin.menu.destroy', $item) }}" onsubmit="return confirm('Hapus hidangan {{ addslashes($item->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-kopi-dim hover:text-marun cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-kopi-dim space-y-3">
                                <p>Belum ada hidangan ditemukan.</p>
                                <a href="{{ route('admin.menu.create') }}" class="inline-block px-5 py-2 rounded-xl bg-[#18130F] text-gading text-xs font-semibold">
                                    + Tambah Hidangan
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function kapauMenuManager(config) {
            return {
                visibleIds: config.visibleIds || [],
                totalMenuCount: config.totalMenuCount || 0,
                selectedIds: [],
                bulkActionName: '',

                get allSelected() {
                    return this.visibleIds.length > 0 && this.selectedIds.length === this.visibleIds.length;
                },

                isSelected(id) {
                    return this.selectedIds.includes(id);
                },

                toggleItem(id) {
                    if (this.isSelected(id)) {
                        this.selectedIds = this.selectedIds.filter((x) => x !== id);
                    } else {
                        this.selectedIds = [...this.selectedIds, id];
                    }
                },

                toggleAll() {
                    if (this.allSelected) {
                        this.selectedIds = [];
                    } else {
                        this.selectedIds = [...this.visibleIds];
                    }
                },

                clearSelection() {
                    this.selectedIds = [];
                },

                submitSelected(action) {
                    if (this.selectedIds.length === 0) return;
                    this.bulkActionName = action;
                    this.$nextTick(() => this.$refs.bulkForm.submit());
                },

                deleteSelected() {
                    if (this.selectedIds.length === 0) return;
                    if (!confirm('Yakin ingin menghapus ' + this.selectedIds.length + ' hidangan terpilih dari daftar menu?')) return;
                    this.bulkActionName = 'delete_selected';
                    this.$nextTick(() => this.$refs.bulkForm.submit());
                },

                deleteAllMenus() {
                    if (this.totalMenuCount <= 0) return;
                    if (!confirm('PERINGATAN: Yakin ingin menghapus SELURUH ' + this.totalMenuCount + ' hidangan dari daftar menu? Tindakan ini tidak dapat dibatalkan.')) return;
                    this.bulkActionName = 'delete_all';
                    this.$nextTick(() => this.$refs.bulkForm.submit());
                }
            };
        }
    </script>
</x-layouts.admin>
