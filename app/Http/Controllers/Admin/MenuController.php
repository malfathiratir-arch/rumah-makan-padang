<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMenuItemRequest;
use App\Http\Requests\Admin\UpdateMenuItemRequest;
use App\Models\Category;
use App\Models\MenuItem;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    private const DEFAULT_DESCRIPTION = 'Hidangan autentik Nagari Kapau yang dimasak segar di dapur KAPAU 99.';

    public function __construct(
        private readonly ImageService $imageService
    ) {}

    public function index(Request $request): View
    {
        $categories = Category::query()->ordered()->get();

        $query = MenuItem::query()
            ->with('category')
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->input('category_id'));
        }

        if ($request->filled('q')) {
            $term = '%'.trim((string) $request->input('q')).'%';
            $query->where('name', 'like', $term);
        }

        return view('admin.menu.index', [
            'menuItems' => $query->get(),
            'totalMenuCount' => MenuItem::query()->count(),
            'categories' => $categories,
        ]);
    }

    public function create(): View
    {
        return view('admin.menu.form', [
            'menuItem' => new MenuItem(['is_available' => true, 'spice_level' => 0, 'sort_order' => 10]),
            'categories' => Category::query()->ordered()->get(),
            'isEdit' => false,
        ]);
    }

    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $usedSlugs = MenuItem::query()->pluck('slug')->all();
        $slug = $this->generateUniqueSlug($data['name'], $usedSlugs);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->storeMenuImage($request->file('image'));
        }

        $isSpicy = $request->boolean('is_spicy');
        $description = trim((string) ($data['description'] ?? ''));

        MenuItem::query()->create([
            'category_id' => $data['category_id'],
            'name' => trim($data['name']),
            'slug' => $slug,
            'subtitle' => filled($data['subtitle'] ?? null) ? trim((string) $data['subtitle']) : null,
            'description' => $description !== '' ? $description : self::DEFAULT_DESCRIPTION,
            'price' => (int) $data['price'],
            'image_path' => $imagePath,
            'is_signature' => $request->boolean('is_signature'),
            'is_spicy' => $isSpicy,
            'spice_level' => $isSpicy ? max(1, (int) ($data['spice_level'] ?? 1)) : 0,
            'is_available' => $request->boolean('is_available', true),
            'sort_order' => (int) ($data['sort_order'] ?? 10),
        ]);

        return redirect()->route('admin.menu.index')
            ->with('status', 'Hidangan "'.trim($data['name']).'" berhasil ditambahkan.');
    }

    public function storeBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:30'],
            'items.*.category_id' => ['required', 'exists:categories,id'],
            'items.*.name' => ['required', 'string', 'max:120'],
            'items.*.subtitle' => ['nullable', 'string', 'max:140'],
            'items.*.description' => ['nullable', 'string', 'max:1000'],
            'items.*.price' => ['required', 'integer', 'min:500', 'max:10000000'],
            'items.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:6144'],
            'items.*.is_signature' => ['nullable', 'boolean'],
            'items.*.is_spicy' => ['nullable', 'boolean'],
            'items.*.spice_level' => ['nullable', 'integer', 'min:0', 'max:3'],
            'items.*.is_available' => ['nullable', 'boolean'],
            'items.*.sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], [
            'items.required' => 'Minimal isi 1 hidangan untuk disimpan.',
            'items.max' => 'Maksimal 30 hidangan dalam sekali simpan.',
            'items.*.category_id.required' => 'Kategori pada setiap baris hidangan wajib dipilih.',
            'items.*.name.required' => 'Nama hidangan pada setiap baris wajib diisi.',
            'items.*.price.required' => 'Harga hidangan pada setiap baris wajib diisi.',
            'items.*.price.min' => 'Harga hidangan minimal Rp500.',
            'items.*.image.image' => 'File foto harus berupa gambar (JPG, PNG, atau WebP).',
            'items.*.image.max' => 'Ukuran setiap foto hidangan maksimal 6 MB.',
        ]);

        $itemsInput = $validated['items'];
        $createdNames = [];

        DB::transaction(function () use ($request, $itemsInput, &$createdNames): void {
            $usedSlugs = MenuItem::query()->pluck('slug')->all();

            foreach ($itemsInput as $index => $row) {
                $name = trim((string) $row['name']);
                $slug = $this->generateUniqueSlug($name, $usedSlugs);
                $usedSlugs[] = $slug;

                $imagePath = null;
                $uploadedFile = $request->file("items.{$index}.image");
                if ($uploadedFile) {
                    $imagePath = $this->imageService->storeMenuImage($uploadedFile);
                }

                $isSpicy = filter_var($row['is_spicy'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $isSignature = filter_var($row['is_signature'] ?? false, FILTER_VALIDATE_BOOLEAN);
                $isAvailable = array_key_exists('is_available', $row)
                    ? filter_var($row['is_available'], FILTER_VALIDATE_BOOLEAN)
                    : true;
                $description = trim((string) ($row['description'] ?? ''));

                MenuItem::query()->create([
                    'category_id' => (int) $row['category_id'],
                    'name' => $name,
                    'slug' => $slug,
                    'subtitle' => filled($row['subtitle'] ?? null) ? trim((string) $row['subtitle']) : null,
                    'description' => $description !== '' ? $description : self::DEFAULT_DESCRIPTION,
                    'price' => (int) $row['price'],
                    'image_path' => $imagePath,
                    'is_signature' => $isSignature,
                    'is_spicy' => $isSpicy,
                    'spice_level' => $isSpicy ? max(1, (int) ($row['spice_level'] ?? 1)) : 0,
                    'is_available' => $isAvailable,
                    'sort_order' => (int) ($row['sort_order'] ?? 10),
                ]);

                $createdNames[] = $name;
            }
        });

        $count = count($createdNames);
        $message = $count === 1
            ? 'Hidangan "'.$createdNames[0].'" berhasil ditambahkan.'
            : $count.' hidangan baru berhasil ditambahkan sekaligus ke daftar menu.';

        return redirect()->route('admin.menu.index')->with('status', $message);
    }

    public function edit(MenuItem $menuItem): View
    {
        return view('admin.menu.form', [
            'menuItem' => $menuItem,
            'categories' => Category::query()->ordered()->get(),
            'isEdit' => true,
        ]);
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $request->validated();
        $imagePath = $menuItem->image_path;

        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->storeMenuImage($request->file('image'), $menuItem->image_path);
        }

        $isSpicy = $request->boolean('is_spicy');
        $description = trim((string) ($data['description'] ?? ''));

        $menuItem->update([
            'category_id' => $data['category_id'],
            'name' => trim($data['name']),
            'subtitle' => filled($data['subtitle'] ?? null) ? trim((string) $data['subtitle']) : null,
            'description' => $description !== '' ? $description : self::DEFAULT_DESCRIPTION,
            'price' => (int) $data['price'],
            'image_path' => $imagePath,
            'is_signature' => $request->boolean('is_signature'),
            'is_spicy' => $isSpicy,
            'spice_level' => $isSpicy ? max(1, (int) ($data['spice_level'] ?? 1)) : 0,
            'is_available' => $request->boolean('is_available'),
            'sort_order' => (int) ($data['sort_order'] ?? $menuItem->sort_order),
        ]);

        return redirect()->route('admin.menu.index')
            ->with('status', 'Hidangan "'.$menuItem->name.'" berhasil diperbarui.');
    }

    public function toggleAvailability(MenuItem $menuItem): RedirectResponse
    {
        $menuItem->update(['is_available' => ! $menuItem->is_available]);

        return back()->with('status', sprintf(
            '%s ditandai sebagai %s.',
            $menuItem->name,
            $menuItem->is_available ? 'Tersedia' : 'Habis / Nonaktif'
        ));
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', Rule::in(['delete_selected', 'delete_all', 'mark_available', 'mark_unavailable'])],
            'ids' => ['nullable', 'array'],
            'ids.*' => ['integer', 'exists:menu_items,id'],
        ]);

        $action = $validated['action'];

        if ($action === 'delete_all') {
            $items = MenuItem::query()->get(['id', 'image_path']);
            $count = $items->count();

            if ($count === 0) {
                return redirect()->route('admin.menu.index')->with('status', 'Daftar menu sudah kosong.');
            }

            DB::transaction(function () use ($items): void {
                foreach ($items as $item) {
                    $this->imageService->deleteMenuImage($item->image_path);
                }
                MenuItem::query()->delete();
            });

            return redirect()->route('admin.menu.index')
                ->with('status', "Seluruh {$count} hidangan telah dihapus dari daftar menu.");
        }

        $ids = array_values(array_unique(array_map('intval', $validated['ids'] ?? [])));

        if (count($ids) === 0) {
            return redirect()->route('admin.menu.index')
                ->with('error', 'Pilih minimal satu hidangan terlebih dahulu.');
        }

        if ($action === 'delete_selected') {
            $items = MenuItem::query()->whereIn('id', $ids)->get(['id', 'image_path']);
            $count = $items->count();

            DB::transaction(function () use ($items, $ids): void {
                foreach ($items as $item) {
                    $this->imageService->deleteMenuImage($item->image_path);
                }
                MenuItem::query()->whereIn('id', $ids)->delete();
            });

            return redirect()->route('admin.menu.index')
                ->with('status', "{$count} hidangan terpilih berhasil dihapus.");
        }

        $available = $action === 'mark_available';
        $updated = MenuItem::query()->whereIn('id', $ids)->update(['is_available' => $available]);

        return redirect()->route('admin.menu.index')->with(
            'status',
            sprintf('%d hidangan terpilih ditandai sebagai %s.', $updated, $available ? 'Tersedia' : 'Habis / Nonaktif')
        );
    }

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $name = $menuItem->name;
        $this->imageService->deleteMenuImage($menuItem->image_path);
        $menuItem->delete();

        return redirect()->route('admin.menu.index')
            ->with('status', 'Hidangan "'.$name.'" telah dihapus.');
    }

    /**
     * @param  array<int, string>  $usedSlugs
     */
    private function generateUniqueSlug(string $name, array $usedSlugs): string
    {
        $slugBase = Str::slug($name);
        if ($slugBase === '') {
            $slugBase = 'hidangan';
        }

        $slug = $slugBase;
        $counter = 2;
        while (in_array($slug, $usedSlugs, true)) {
            $slug = $slugBase.'-'.$counter++;
        }

        return $slug;
    }
}
