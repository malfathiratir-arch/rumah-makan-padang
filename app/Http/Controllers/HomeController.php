<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount(['menuItems as available_items_count' => fn ($q) => $q->available()])
            ->get();

        $signatureDishes = MenuItem::query()
            ->with('category')
            ->available()
            ->signature()
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->take(6)
            ->get();

        $testimonials = [
            [
                'quote' => 'Rendangnya mengingatkan saya pada masakan nenek di Agam. Tidak manis, bumbu dedaknya hitam kering, dan berminyak wangi dari santan asli.',
                'author' => 'Budi Santoso',
                'context' => 'Arsitek · Bogor',
            ],
            [
                'quote' => 'Gulai tambusu dan dendeng batokoknya konsisten setiap kali kami menjamu klien dari luar kota. Ruangnya tenang, pelayanannya tidak tergesa.',
                'author' => 'Nadia Larasati',
                'context' => 'Tamu Akhir Pekan · Puncak',
            ],
            [
                'quote' => 'Teh taluanya berbusa halus tanpa amis, diseruput setelah gulai kepala ikan. Tempat Padang yang jarang memperlakukan resep tradisional seserius ini.',
                'author' => 'Rizal Effendi',
                'context' => 'Penulis Kuliner · Jakarta',
            ],
        ];

        $availableMenuCount = MenuItem::query()->available()->count();

        return view('home', [
            'categories' => $categories,
            'signatureDishes' => $signatureDishes,
            'availableMenuCount' => $availableMenuCount,
            'testimonials' => $testimonials,
        ]);
    }
}
