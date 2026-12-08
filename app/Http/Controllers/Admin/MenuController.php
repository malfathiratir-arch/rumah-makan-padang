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
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuController extends Controller
{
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
        $slugBase = Str::slug($data['name']);
        $slug = $slugBase;
        $counter = 2;
        while (MenuItem::query()->where('slug', $slug)->exists()) {
            $slug = $slugBase.'-'.$counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $this->imageService->storeMenuImage($request->file('image'));
        }

        $isSpicy = $request->boolean('is_spicy');

        MenuItem::query()->create([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $slug,
            'subtitle' => $data['subtitle'] ?? null,
            'description' => $data['description'],
            'price' => (int) $data['price'],
            'image_path' => $imagePath,
            'is_signature' => $request->boolean('is_signature'),
            'is_spicy' => $isSpicy,
            'spice_level' => $isSpicy ? max(1, (int) ($data['spice_level'] ?? 1)) : 0,
            'is_available' => $request->boolean('is_available', true),
            'sort_order' => (int) ($data['sort_order'] ?? 10),
        ]);

        return redirect()->route('admin.menu.index')
            ->with('status', 'Hidangan "'.$data['name'].'" berhasil ditambahkan.');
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

        $menuItem->update([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'subtitle' => $data['subtitle'] ?? null,
            'description' => $data['description'],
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

    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $name = $menuItem->name;
        $this->imageService->deleteMenuImage($menuItem->image_path);
        $menuItem->delete();

        return redirect()->route('admin.menu.index')
            ->with('status', 'Hidangan "'.$name.'" telah dihapus.');
    }
}
