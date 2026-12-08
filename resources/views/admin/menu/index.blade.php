<x-layouts.admin title="Kelola Daftar Menu">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-6 border-b border-garis">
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

        <a href="{{ route('admin.menu.create') }}" class="btn-ink py-2.5 px-5 text-xs whitespace-nowrap shrink-0">+ Tambah Hidangan</a>
    </div>

    <div class="panel-editorial overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-garis bg-gading/80 text-[10px] uppercase tracking-[0.22em] text-kopi-dim">
                <tr>
                    <th class="px-5 py-3.5 font-medium min-w-[270px]">Hidangan</th>
                    <th class="px-4 py-3.5 font-medium whitespace-nowrap">Kategori</th>
                    <th class="px-4 py-3.5 font-medium whitespace-nowrap">Harga</th>
                    <th class="px-4 py-3.5 font-medium">Catatan</th>
                    <th class="px-4 py-3.5 font-medium whitespace-nowrap">Status</th>
                    <th class="px-5 py-3.5 font-medium text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-garis">
                @forelse($menuItems as $item)
                    <tr class="hover:bg-gading/60 transition-colors">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-14 h-11 object-cover bg-krem border border-garis shrink-0">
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
                                    class="px-3 py-1 text-[10px] uppercase tracking-[0.18em] border cursor-pointer transition-colors {{ $item->is_available ? 'border-champagne/70 bg-gading text-kopi hover:border-kopi' : 'border-garis bg-krem text-kopi-dim' }}"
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
                        <td colspan="6" class="px-5 py-12 text-center text-kopi-dim">Belum ada hidangan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.admin>
