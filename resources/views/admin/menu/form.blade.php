<x-layouts.admin :title="$isEdit ? 'Ubah Hidangan' : 'Tambah Hidangan Baru'">
    <div class="max-w-3xl">
        <form
            method="POST"
            action="{{ $isEdit ? route('admin.menu.update', $menuItem) : route('admin.menu.store') }}"
            enctype="multipart/form-data"
            class="panel-editorial p-6 sm:p-9 space-y-7"
        >
            @csrf
            @if($isEdit) @method('PUT') @endif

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
                    <input id="price" type="number" name="price" min="1000" step="500" value="{{ old('price', $menuItem->price) }}" required class="input-editorial tabular-nums">
                </div>

                <div>
                    <label for="subtitle" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Catatan Singkat (Subjudul)</label>
                    <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle', $menuItem->subtitle) }}" placeholder="Misal: Masak 8 jam · Santan murni" class="input-editorial">
                </div>
            </div>

            <div>
                <label for="description" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Deskripsi Hidangan *</label>
                <textarea id="description" name="description" rows="3" required class="input-editorial">{{ old('description', $menuItem->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-6 items-center border-t border-garis pt-7">
                <div class="sm:col-span-4">
                    <img src="{{ $menuItem->image_url }}" alt="{{ $menuItem->name ?: 'Pratinjau' }}" class="w-full aspect-[4/3] object-cover bg-krem border border-garis">
                </div>
                <div class="sm:col-span-8 space-y-2.5">
                    <label for="image" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim">Foto Hidangan (JPG, PNG, WebP — maks. 4 MB)</label>
                    <input id="image" type="file" name="image" accept="image/*" class="input-editorial text-xs">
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
                        <input type="checkbox" name="is_spicy" value="1" @checked(old('is_spicy', $menuItem->is_spicy)) class="accent-kopi">
                        <span>Tandai sebagai <strong>Pedas</strong></span>
                    </label>
                    <label class="flex items-center gap-3 text-sm text-kopi cursor-pointer">
                        <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $menuItem->is_available ?? true)) class="accent-kopi">
                        <span>Tersedia untuk dipesan</span>
                    </label>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="spice_level" class="block text-[11px] uppercase tracking-[0.2em] text-kopi-dim mb-2">Tingkat Pedas</label>
                        <select id="spice_level" name="spice_level" class="input-editorial text-sm">
                            <option value="0" @selected((int) old('spice_level', $menuItem->spice_level) === 0)>Tidak Pedas</option>
                            <option value="1" @selected((int) old('spice_level', $menuItem->spice_level) === 1)>Level 1 — Pedas Halus</option>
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
                    {{ $isEdit ? 'Simpan Perubahan' : 'Tambahkan Hidangan' }}
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
