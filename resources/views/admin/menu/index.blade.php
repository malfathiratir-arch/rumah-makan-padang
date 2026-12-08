<x-layouts.admin title="Kelola Daftar Menu">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.menu.index') }}" class="flex flex-wrap items-center gap-3 flex-1">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama hidangan..." class="input-editorial max-w-xs py-2.5 text-sm">
            <select name="category_id" class="input-editorial max-w-[200px] py-2.5 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected((string) request('category_id') === (string) $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn-outline py-2.5 px-4 text-xs cursor-pointer">Saring</button>
            @if(request()->filled('q') || request()->filled('category_id'))
                <a href="{{ route('admin.menu.index') }}" class="text-xs text-kopi-dim hover:text-marun">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.menu.create') }}" class="btn-primary py-2.5 px-5 text-xs shrink-0">+ Tambah Hidangan</a>
    </div>

    <div class="card-luxury overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-garis bg-gading text-[11px] uppercase tracking-[0.2em] text-kopi-dim">
                <tr>
                    <th class="px-5 py-3.5">Hidangan</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Harga</th>
                    <th class="px-5 py-3.5">Label</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis">
                @forelse($menuItems as $item)
                    <tr class="hover:bg-gading/70 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-14 h-11 object-cover rounded-lg bg-krem shrink-0">
                                <div>
                                    <p class="font-serif text-lg font-medium text-kopi leading-tight">{{ $item->name }}</p>
                                    @if($item->subtitle)
                                        <p class="text-xs text-kopi-dim mt-0.5">{{ $item->subtitle }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4 text-kopi-muted">{{ $item->category?->name }}</td>
                        <td class="px-5 py-4 text-kopi font-medium tabular-nums">{{ $item->formatted_price }}</td>
                        <td class="px-5 py-4">
                            <div class="flex flex-wrap gap-1.5">
                                @if($item->is_signature)
                                    <span class="px-2 py-0.5 rounded bg-marun text-[10px] uppercase tracking-[0.16em] text-gading">Andalan</span>
                                @endif
                                @if($item->is_spicy)
                                    <span class="px-2 py-0.5 rounded bg-krem border border-champagne/50 text-[10px] uppercase tracking-[0.16em] text-marun">{{ $item->spice_label }}</span>
                                @endif
                                @if(! $item->is_signature && ! $item->is_spicy)
                                    <span class="text-xs text-kopi-dim">—</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <form method="POST" action="{{ route('admin.menu.toggle', $item) }}">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="px-2.5 py-1 rounded text-[10px] uppercase tracking-[0.16em] border cursor-pointer transition-colors {{ $item->is_available ? 'border-champagne/60 bg-krem text-kopi hover:border-marun' : 'border-garis bg-[#F2EFEA] text-kopi-dim' }}"
                                >
                                    {{ $item->is_available ? 'Tersedia' : 'Habis' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-3 text-xs">
                                <a href="{{ route('admin.menu.edit', $item) }}" class="text-marun font-medium hover:underline">Ubah</a>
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
                        <td colspan="6" class="px-5 py-10 text-center text-kopi-dim">Belum ada hidangan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
