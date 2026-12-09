<x-layouts.admin :title="$isEdit ? 'Ubah Hidangan' : 'Tambah Hidangan Baru'">
    @if($isEdit)
        <!-- Form Ubah 1 Hidangan -->
        <div
            class="max-w-3xl"
            x-data="{
                previewUrl: @js($menuItem->image_url),
                isSpicy: {{ old('is_spicy', $menuItem->is_spicy) ? 'true' : 'false' }},
                onFileChange(e) {
                    const file = e.target.files?.[0];
                    if (file) this.previewUrl = URL.createObjectURL(file);
                }
            }"
        >
            <form
                method="POST"
                action="{{ route('admin.menu.update', $menuItem) }}"
                enctype="multipart/form-data"
                class="bg-white rounded-2xl border border-garis p-6 sm:p-9 space-y-7 shadow-2xs"
            >
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Nama Hidangan *</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $menuItem->name) }}" required class="input-editorial">
                    </div>

                    <div>
                        <label for="category_id" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Kategori *</label>
                        <select id="category_id" name="category_id" required class="input-editorial">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected((string) old('category_id', $menuItem->category_id) === (string) $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="price" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Harga (Rp) *</label>
                        <input id="price" type="number" name="price" min="500" step="500" value="{{ old('price', $menuItem->price) }}" required class="input-editorial tabular-nums">
                    </div>

                    <div>
                        <label for="subtitle" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Catatan Singkat (Opsional)</label>
                        <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle', $menuItem->subtitle) }}" placeholder="Misal: Masak 8 jam · Santan murni" class="input-editorial">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Deskripsi Hidangan (Opsional)</label>
                    <textarea id="description" name="description" rows="3" placeholder="Kosongkan untuk deskripsi standar KAPAU 99" class="input-editorial">{{ old('description', $menuItem->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center border-t border-garis pt-7">
                    <div class="sm:col-span-4">
                        <img :src="previewUrl" alt="{{ $menuItem->name ?: 'Pratinjau' }}" class="w-full aspect-[4/3] object-cover rounded-xl bg-krem border border-garis">
                    </div>
                    <div class="sm:col-span-8 space-y-2.5">
                        <label for="image" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim">Foto Hidangan (JPG, PNG, WebP — maks. 6 MB)</label>
                        <input id="image" type="file" name="image" accept="image/*" x-on:change="onFileChange($event)" class="input-editorial text-xs">
                        <p class="text-xs text-kopi-dim leading-relaxed">Foto yang diunggah otomatis diubah ukuran dan dikompresi ke format WebP ringan.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 border-t border-garis pt-7">
                    <div class="space-y-3.5">
                        <label class="flex items-center gap-3 text-sm text-kopi cursor-pointer">
                            <input type="checkbox" name="is_signature" value="1" @checked(old('is_signature', $menuItem->is_signature)) class="accent-kopi">
                            <span>Tandai sebagai <strong>Andalan</strong></span>
                        </label>
                        <label class="flex items-center gap-3 text-sm text-kopi cursor-pointer">
                            <input type="checkbox" name="is_spicy" value="1" x-model="isSpicy" class="accent-kopi">
                            <span>Tandai sebagai <strong>Pedas</strong></span>
                        </label>
                        <label class="flex items-center gap-3 text-sm text-kopi cursor-pointer">
                            <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $menuItem->is_available ?? true)) class="accent-kopi">
                            <span>Tersedia untuk dipesan</span>
                        </label>
                    </div>

                    <div class="space-y-4">
                        <div x-show="isSpicy">
                            <label for="spice_level" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Tingkat Pedas</label>
                            <select id="spice_level" name="spice_level" class="input-editorial text-sm">
                                <option value="1" @selected((int) old('spice_level', max(1, (int) $menuItem->spice_level)) === 1)>Level 1 — Pedas Halus</option>
                                <option value="2" @selected((int) old('spice_level', $menuItem->spice_level) === 2)>Level 2 — Pedas Kapau</option>
                                <option value="3" @selected((int) old('spice_level', $menuItem->spice_level) === 3)>Level 3 — Pedas Nampol</option>
                            </select>
                        </div>
                        <div>
                            <label for="sort_order" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Urutan Tampil</label>
                            <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $menuItem->sort_order ?? 10) }}" class="input-editorial tabular-nums">
                        </div>
                    </div>
                </div>

                <div class="pt-6 border-t border-garis flex items-center justify-between gap-4">
                    <a href="{{ route('admin.menu.index') }}" class="btn-outline py-2.5 px-6 text-xs">Batal</a>
                    <button type="submit" class="btn-ink py-2.5 px-7 text-xs cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    @else
        <!-- Form Tambah 1 atau Banyak Hidangan Sekaligus -->
        @php
            $defaultCategoryId = (string) ($categories->first()?->id ?? '');
            $oldItems = old('items');
            $initialRows = is_array($oldItems) && count($oldItems) > 0
                ? collect($oldItems)->values()->map(fn ($r, $i) => [
                    'uid' => $i + 1,
                    'name' => (string) ($r['name'] ?? ''),
                    'category_id' => (string) ($r['category_id'] ?? $defaultCategoryId),
                    'price' => (string) ($r['price'] ?? ''),
                    'subtitle' => (string) ($r['subtitle'] ?? ''),
                    'description' => (string) ($r['description'] ?? ''),
                    'is_signature' => filter_var($r['is_signature'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'is_spicy' => filter_var($r['is_spicy'] ?? false, FILTER_VALIDATE_BOOLEAN),
                    'spice_level' => (int) ($r['spice_level'] ?? 1),
                    'is_available' => array_key_exists('is_available', $r) ? filter_var($r['is_available'], FILTER_VALIDATE_BOOLEAN) : true,
                    'sort_order' => (int) ($r['sort_order'] ?? 10),
                    'previewUrl' => null,
                ])->all()
                : [[
                    'uid' => 1,
                    'name' => '',
                    'category_id' => $defaultCategoryId,
                    'price' => '',
                    'subtitle' => '',
                    'description' => '',
                    'is_signature' => false,
                    'is_spicy' => false,
                    'spice_level' => 1,
                    'is_available' => true,
                    'sort_order' => 10,
                    'previewUrl' => null,
                ]];
        @endphp

        <div
            class="max-w-5xl space-y-6"
            x-data="kapauBulkMenuForm({
                defaultCategoryId: @js($defaultCategoryId),
                fallbackImage: @js(asset('images/menu/rendang.webp')),
                initialRows: @js($initialRows)
            })"
        >
            <!-- Bilah Kontrol Tambah Banyak Baris -->
            <div class="rounded-2xl bg-[#18130F] text-gading border border-[#2E251D] p-5 sm:p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2.5">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#C6A266]/20 border border-[#C6A266]/45 text-[#DEC08A] text-[10px] font-bold uppercase tracking-[0.16em]">
                            Input Cepat
                        </span>
                        <span class="text-xs text-gading/70 tabular-nums">
                            <strong class="text-gading" x-text="rows.length"></strong> / 30 hidangan
                        </span>
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl text-gading leading-tight">
                        Tambah Satu atau Banyak Hidangan Sekaligus
                    </h2>
                    <p class="text-xs text-gading/65">
                        Tekan tombol di kanan untuk menambah banyak baris sekaligus tanpa bolak-balik halaman. Deskripsi &amp; foto boleh dikosongkan dulu.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button
                        type="button"
                        x-on:click="addRows(1)"
                        :disabled="rows.length >= 30"
                        class="px-3.5 py-2.5 rounded-xl bg-[#C6A266] hover:bg-[#D5B57D] disabled:opacity-40 text-[#18130F] text-xs font-bold cursor-pointer transition-colors"
                    >
                        + 1 Baris
                    </button>
                    <button
                        type="button"
                        x-on:click="addRows(3)"
                        :disabled="rows.length >= 30"
                        class="px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/16 disabled:opacity-40 border border-white/15 text-gading text-xs font-semibold cursor-pointer transition-colors"
                    >
                        + 3 Sekaligus
                    </button>
                    <button
                        type="button"
                        x-on:click="addRows(5)"
                        :disabled="rows.length >= 30"
                        class="px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/16 disabled:opacity-40 border border-white/15 text-gading text-xs font-semibold cursor-pointer transition-colors"
                    >
                        + 5 Sekaligus
                    </button>
                </div>
            </div>

            <form
                method="POST"
                action="{{ route('admin.menu.bulk.store') }}"
                enctype="multipart/form-data"
                class="space-y-5"
            >
                @csrf

                <template x-for="(row, idx) in rows" :key="row.uid">
                    <section class="bg-white rounded-2xl border border-garis shadow-2xs overflow-hidden">
                        <!-- Header Kartu Baris -->
                        <div class="px-5 sm:px-7 py-3.5 bg-[#FAF8F4] border-b border-garis flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-7 h-7 rounded-lg bg-[#18130F] text-[#DEC08A] text-xs font-bold inline-flex items-center justify-center tabular-nums shrink-0" x-text="idx + 1"></span>
                                <p class="text-sm font-semibold text-kopi truncate" x-text="row.name.trim() !== '' ? row.name : 'Hidangan Baru #' + (idx + 1)"></p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button
                                    type="button"
                                    x-on:click="duplicateRow(idx)"
                                    :disabled="rows.length >= 30"
                                    class="px-2.5 py-1 rounded-lg border border-garis bg-white hover:border-kopi disabled:opacity-40 text-[11px] font-medium text-kopi cursor-pointer transition-colors"
                                    title="Salin kategori, harga, dan pengaturan ke baris baru"
                                >
                                    Duplikat
                                </button>
                                <button
                                    type="button"
                                    x-show="rows.length > 1"
                                    x-on:click="removeRow(idx)"
                                    class="px-2.5 py-1 rounded-lg border border-marun/25 bg-marun/6 hover:bg-marun hover:text-gading text-[11px] font-semibold text-marun cursor-pointer transition-colors"
                                >
                                    Hapus Baris
                                </button>
                            </div>
                        </div>

                        <div class="p-5 sm:p-7 space-y-5">
                            <!-- Field Inti: Nama, Kategori, Harga -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-5">
                                    <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Nama Hidangan *</label>
                                    <input
                                        type="text"
                                        :name="'items[' + idx + '][name]'"
                                        x-model="row.name"
                                        required
                                        placeholder="Contoh: Gulai Otak Kapau"
                                        class="input-editorial py-2.5 text-sm"
                                    >
                                </div>

                                <div class="sm:col-span-4">
                                    <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Kategori *</label>
                                    <select
                                        :name="'items[' + idx + '][category_id]'"
                                        x-model="row.category_id"
                                        required
                                        class="input-editorial py-2.5 text-sm"
                                    >
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block text-[10px] uppercase tracking-[0.2em] text-kopi-dim mb-1.5">Harga (Rp) *</label>
                                    <input
                                        type="number"
                                        :name="'items[' + idx + '][price]'"
                                        x-model="row.price"
                                        min="500"
                                        step="500"
                                        required
                                        placeholder="35000"
                                        class="input-editorial py-2.5 text-sm tabular-nums"
                                    >
                                </div>
                            </div>

                            <!-- Foto & Catatan Opsional -->
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start pt-3 border-t border-garis/70">
                                <div class="sm:col-span-4 flex items-center gap-3">
                                    <img
                                        :src="row.previewUrl || fallbackImage"
                                        alt="Pratinjau foto"
                                        class="w-16 h-14 rounded-xl object-cover bg-krem border border-garis shrink-0"
                                    >
                                    <div class="min-w-0 flex-1">
                                        <label class="block text-[10px] uppercase tracking-[0.18em] text-kopi-dim mb-1">Foto (Opsional)</label>
                                        <input
                                            type="file"
                                            :name="'items[' + idx + '][image]'"
                                            accept="image/*"
                                            x-on:change="onRowFileChange(idx, $event)"
                                            class="block w-full text-[11px] text-kopi-muted file:mr-2 file:py-1.5 file:px-2.5 file:rounded-lg file:border file:border-garis file:bg-gading file:text-[11px] file:font-medium file:text-kopi cursor-pointer"
                                        >
                                    </div>
                                </div>

                                <div class="sm:col-span-4">
                                    <label class="block text-[10px] uppercase tracking-[0.18em] text-kopi-dim mb-1">Catatan Singkat (Opsional)</label>
                                    <input
                                        type="text"
                                        :name="'items[' + idx + '][subtitle]'"
                                        x-model="row.subtitle"
                                        placeholder="Misal: Santan murni · Kuah kuning"
                                        class="input-editorial py-2 text-xs"
                                    >
                                </div>

                                <div class="sm:col-span-4">
                                    <label class="block text-[10px] uppercase tracking-[0.18em] text-kopi-dim mb-1">Deskripsi (Opsional)</label>
                                    <input
                                        type="text"
                                        :name="'items[' + idx + '][description]'"
                                        x-model="row.description"
                                        placeholder="Otomatis terisi bila dikosongkan"
                                        class="input-editorial py-2 text-xs"
                                    >
                                </div>
                            </div>

                            <!-- Opsi Centang Ringkas -->
                            <div class="flex flex-wrap items-center justify-between gap-4 pt-3 border-t border-garis/70 text-xs">
                                <div class="flex flex-wrap items-center gap-5">
                                    <input type="hidden" :name="'items[' + idx + '][is_signature]'" :value="row.is_signature ? '1' : '0'">
                                    <label class="inline-flex items-center gap-2 text-kopi cursor-pointer">
                                        <input type="checkbox" x-model="row.is_signature" class="accent-kopi">
                                        <span>Andalan</span>
                                    </label>

                                    <input type="hidden" :name="'items[' + idx + '][is_spicy]'" :value="row.is_spicy ? '1' : '0'">
                                    <label class="inline-flex items-center gap-2 text-kopi cursor-pointer">
                                        <input type="checkbox" x-model="row.is_spicy" class="accent-kopi">
                                        <span>Pedas</span>
                                    </label>

                                    <select
                                        x-show="row.is_spicy"
                                        :name="'items[' + idx + '][spice_level]'"
                                        x-model="row.spice_level"
                                        class="rounded-lg border border-garis bg-gading text-xs text-kopi px-2.5 py-1"
                                    >
                                        <option value="1">Pedas Halus</option>
                                        <option value="2">Pedas Kapau</option>
                                        <option value="3">Pedas Nampol</option>
                                    </select>

                                    <input type="hidden" :name="'items[' + idx + '][is_available]'" :value="row.is_available ? '1' : '0'">
                                    <label class="inline-flex items-center gap-2 text-kopi cursor-pointer">
                                        <input type="checkbox" x-model="row.is_available" class="accent-kopi">
                                        <span>Tersedia</span>
                                    </label>
                                </div>

                                <div class="inline-flex items-center gap-2">
                                    <span class="text-[10px] uppercase tracking-[0.16em] text-kopi-dim">Urutan</span>
                                    <input
                                        type="number"
                                        :name="'items[' + idx + '][sort_order]'"
                                        x-model="row.sort_order"
                                        min="0"
                                        max="999"
                                        class="w-18 rounded-lg border border-garis bg-gading px-2.5 py-1 text-xs text-kopi tabular-nums"
                                    >
                                </div>
                            </div>
                        </div>
                    </section>
                </template>

                <!-- Bilah Simpan (Normal di HP agar tidak menutupi input, Sticky di Desktop) -->
                <div class="sm:sticky sm:bottom-3 z-20 rounded-2xl bg-white/96 backdrop-blur-sm border border-garis-kuat shadow-lg p-4 sm:px-6 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <a href="{{ route('admin.menu.index') }}" class="btn-outline py-2.5 px-4 text-xs">Batal</a>
                        <button
                            type="button"
                            x-on:click="addRows(1)"
                            :disabled="rows.length >= 30"
                            class="px-4 py-2.5 rounded-xl border border-champagne bg-[#FAF6EE] hover:bg-[#F3EBDD] disabled:opacity-40 text-xs font-semibold text-kopi cursor-pointer transition-colors"
                        >
                            + Tambah Baris Lagi
                        </button>
                    </div>

                    <button type="submit" class="px-6 py-3 rounded-xl bg-marun hover:bg-[#581717] text-gading text-xs font-bold uppercase tracking-[0.16em] cursor-pointer transition-colors">
                        <span x-text="rows.length === 1 ? 'Simpan 1 Hidangan' : 'Simpan ' + rows.length + ' Hidangan Sekaligus'"></span>
                    </button>
                </div>
            </form>
        </div>

        <script>
            function kapauBulkMenuForm(config) {
                return {
                    defaultCategoryId: config.defaultCategoryId,
                    fallbackImage: config.fallbackImage,
                    rows: config.initialRows,
                    nextUid: (config.initialRows?.length || 1) + 1,

                    makeRow(template = null) {
                        const last = template || this.rows[this.rows.length - 1] || null;
                        return {
                            uid: this.nextUid++,
                            name: '',
                            category_id: last ? String(last.category_id) : String(this.defaultCategoryId),
                            price: template ? String(template.price || '') : '',
                            subtitle: '',
                            description: '',
                            is_signature: template ? Boolean(template.is_signature) : false,
                            is_spicy: template ? Boolean(template.is_spicy) : false,
                            spice_level: template ? Number(template.spice_level || 1) : 1,
                            is_available: template ? Boolean(template.is_available) : true,
                            sort_order: last ? Math.min(999, Number(last.sort_order || 10) + 1) : 10,
                            previewUrl: null,
                        };
                    },

                    addRows(count) {
                        const allowed = Math.max(0, 30 - this.rows.length);
                        const n = Math.min(count, allowed);
                        for (let i = 0; i < n; i++) {
                            this.rows.push(this.makeRow());
                        }
                    },

                    duplicateRow(idx) {
                        if (this.rows.length >= 30) return;
                        const source = this.rows[idx];
                        this.rows.splice(idx + 1, 0, this.makeRow(source));
                    },

                    removeRow(idx) {
                        if (this.rows.length <= 1) return;
                        this.rows.splice(idx, 1);
                    },

                    onRowFileChange(idx, event) {
                        const file = event.target.files?.[0];
                        if (file) {
                            this.rows[idx].previewUrl = URL.createObjectURL(file);
                        }
                    }
                };
            }
        </script>
    @endif
</x-layouts.admin>
