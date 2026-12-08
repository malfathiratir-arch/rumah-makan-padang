<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class CategoryAndMenuSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'lauk-daging',
                'name' => 'Lauk Daging',
                'description' => 'Dimasak lambat di kuali besi dengan santan perasan pertama dan rempah giling batu.',
                'icon_path' => null,
                'sort_order' => 1,
                'items' => [
                    [
                        'slug' => 'rendang-daging-kapau',
                        'name' => 'Rendang Daging Kapau',
                        'subtitle' => 'Masak delapan jam · Santan murni',
                        'description' => 'Sengkel sapi pilihan dimasak perlahan delapan jam hingga santan menjadi dedak hitam berminyak. Kering, pekat, dan luruh tanpa perlu pisau.',
                        'price' => 38000,
                        'image_path' => 'images/menu/rendang.webp',
                        'is_signature' => true,
                        'is_spicy' => true,
                        'spice_level' => 2,
                    ],
                    [
                        'slug' => 'dendeng-batokok-lado-mudo',
                        'name' => 'Dendeng Batokok Lado Mudo',
                        'subtitle' => 'Gepuk manual · Cabai hijau tumbuk kasar',
                        'description' => 'Irisan has dalam tipis digepuk tangan, dibakar singkat di atas bara arang, lalu disiram sambal lado mudo dan minyak kelapa hangat.',
                        'price' => 36000,
                        'image_path' => 'images/menu/dendeng-batokok.webp',
                        'is_signature' => true,
                        'is_spicy' => true,
                        'spice_level' => 2,
                    ],
                    [
                        'slug' => 'gulai-tunjang-kikil',
                        'name' => 'Gulai Tunjang Kikil',
                        'subtitle' => 'Kikil kaki sapi · Kuah kunyit kental',
                        'description' => 'Tunjang sapi direbus hingga kenyal lembut dalam kuah gulai kuning beraroma daun jeruk purut, serai, dan asam kandis.',
                        'price' => 35000,
                        'image_path' => 'images/menu/gulai-tunjang.webp',
                        'is_signature' => true,
                        'is_spicy' => true,
                        'spice_level' => 1,
                    ],
                    [
                        'slug' => 'gulai-tambusu',
                        'name' => 'Gulai Tambusu Kapau',
                        'subtitle' => 'Khas Nagari Kapau · Isi telur bebek',
                        'description' => 'Hidangan paling dicari dari Pasar Lereng Bukittinggi: usus sapi diisi kocokan telur bebek dan tahu berbumbu, dimasak utuh dalam gulai hangat.',
                        'price' => 34000,
                        'image_path' => 'images/menu/gulai-tambusu.webp',
                        'is_signature' => true,
                        'is_spicy' => true,
                        'spice_level' => 1,
                    ],
                    [
                        'slug' => 'dendeng-balado-kering',
                        'name' => 'Dendeng Balado Kering',
                        'subtitle' => 'Garing tipis · Lado merah kasar',
                        'description' => 'Daging tipis goreng garing dibalut sambal lado merah tumbuk kasar dengan perasan jeruk nipis yang bersih.',
                        'price' => 36000,
                        'image_path' => 'images/menu/dendeng-balado.webp',
                        'is_signature' => false,
                        'is_spicy' => true,
                        'spice_level' => 3,
                    ],
                ],
            ],
            [
                'slug' => 'ayam',
                'name' => 'Ayam',
                'description' => 'Ayam kampung pilihan diungkep air kelapa dan rempah segar sebelum disentuh wajan atau bara.',
                'icon_path' => null,
                'sort_order' => 2,
                'items' => [
                    [
                        'slug' => 'ayam-pop-bukittinggi',
                        'name' => 'Ayam Pop Bukittinggi',
                        'subtitle' => 'Ungkep air kelapa · Sambal tomat cabai',
                        'description' => 'Ayam kampung muda diungkep lama dalam air kelapa dan bawang putih, digoreng kilat beberapa detik agar tetap lembut berair.',
                        'price' => 30000,
                        'image_path' => 'images/menu/ayam-pop.webp',
                        'is_signature' => true,
                        'is_spicy' => false,
                        'spice_level' => 0,
                    ],
                    [
                        'slug' => 'ayam-gulai-kapau',
                        'name' => 'Ayam Gulai Kapau',
                        'subtitle' => 'Kuah kuning · Daun kunyit segar',
                        'description' => 'Potongan ayam kampung dalam kuah santan kunyit yang lembut, wangi serai, lengkuas, dan daun kunyit muda.',
                        'price' => 29000,
                        'image_path' => 'images/menu/ayam-gulai.webp',
                        'is_signature' => false,
                        'is_spicy' => true,
                        'spice_level' => 1,
                    ],
                    [
                        'slug' => 'ayam-bakar-minang',
                        'name' => 'Ayam Bakar Minang',
                        'subtitle' => 'Bara arang · Olesan santan pekat',
                        'description' => 'Ayam ungkep bumbu kuning dipanggang perlahan sambil terus dioles reduksi santan kental hingga pinggirannya berkaramel.',
                        'price' => 32000,
                        'image_path' => 'images/menu/ayam-bakar.webp',
                        'is_signature' => false,
                        'is_spicy' => true,
                        'spice_level' => 2,
                    ],
                ],
            ],
            [
                'slug' => 'ikan-seafood',
                'name' => 'Ikan & Seafood',
                'description' => 'Hasil laut segar dimasak dalam kuah asam padeh atau gulai kemerahan dengan daun ruku-ruku.',
                'icon_path' => null,
                'sort_order' => 3,
                'items' => [
                    [
                        'slug' => 'gulai-kepala-ikan-kakap',
                        'name' => 'Gulai Kepala Ikan Kakap',
                        'subtitle' => 'Kakap merah utuh · Daun ruku-ruku',
                        'description' => 'Kepala kakap merah segar dimasak dalam kuah gulai kemerahan yang segar oleh asam kandis, kunyit tua, dan daun ruku-ruku.',
                        'price' => 68000,
                        'image_path' => 'images/menu/gulai-kepala-ikan.webp',
                        'is_signature' => true,
                        'is_spicy' => true,
                        'spice_level' => 2,
                    ],
                    [
                        'slug' => 'asam-padeh-tongkol',
                        'name' => 'Asam Padeh Ikan Tongkol',
                        'subtitle' => 'Tanpa santan · Asam kandis & cabai merah',
                        'description' => 'Potongan tongkol segar dalam kuah merah bening tanpa santan. Tajam, asam bersih, dan hangat di tenggorokan.',
                        'price' => 31000,
                        'image_path' => 'images/menu/asam-padeh.webp',
                        'is_signature' => false,
                        'is_spicy' => true,
                        'spice_level' => 3,
                    ],
                    [
                        'slug' => 'udang-balado-petai',
                        'name' => 'Udang Balado Petai',
                        'subtitle' => 'Udang kupas segar · Petai pilihan',
                        'description' => 'Udang ukuran sedang dimasak cepat dengan sambal lado merah tumbuk kasar dan potongan petai renyah.',
                        'price' => 42000,
                        'image_path' => 'images/menu/udang-balado.webp',
                        'is_signature' => false,
                        'is_spicy' => true,
                        'spice_level' => 2,
                    ],
                ],
            ],
            [
                'slug' => 'sayur',
                'name' => 'Sayur & Nasi',
                'description' => 'Pendamping wajib setiap piring nasi kapau, disendok langsung dari panci kuah hangat.',
                'icon_path' => null,
                'sort_order' => 4,
                'items' => [
                    [
                        'slug' => 'gulai-nangka-kapau',
                        'name' => 'Gulai Kapau (Nangka, Kol & Kacang Panjang)',
                        'subtitle' => 'Sayur ciri khas Kapau',
                        'description' => 'Nangka muda, kol, kacang panjang, dan rebung direbus perlahan dalam santan encer berbumbu kunyit yang ringan dan gurih.',
                        'price' => 16000,
                        'image_path' => 'images/menu/gulai-nangka.webp',
                        'is_signature' => true,
                        'is_spicy' => false,
                        'spice_level' => 0,
                    ],
                    [
                        'slug' => 'daun-singkong-rebus',
                        'name' => 'Daun Singkong Rebus & Siram Kuah',
                        'subtitle' => 'Pucuk muda · Hijau segar',
                        'description' => 'Pucuk daun singkong muda direbus pas agar tetap hijau bersih, disiram sedikit kuah gulai pilihan.',
                        'price' => 12000,
                        'image_path' => 'images/menu/daun-singkong.webp',
                        'is_signature' => false,
                        'is_spicy' => false,
                        'spice_level' => 0,
                    ],
                    [
                        'slug' => 'terong-balado-hijau',
                        'name' => 'Terong Balado Hijau',
                        'subtitle' => 'Terong ungu · Lado mudo',
                        'description' => 'Terong ungu goreng lembut berbalut sambal cabai hijau kukus dan bawang merah manis.',
                        'price' => 14000,
                        'image_path' => 'images/menu/terong-balado.webp',
                        'is_signature' => false,
                        'is_spicy' => true,
                        'spice_level' => 1,
                    ],
                    [
                        'slug' => 'nasi-putih-beras-solok',
                        'name' => 'Nasi Putih Beras Solok',
                        'subtitle' => 'Beras Anak Daro · Pera & wangi',
                        'description' => 'Nasi kukus dari beras Solok pilihan yang butirnya pera, tidak lembek, dan tepat menyerap kuah gulai.',
                        'price' => 10000,
                        'image_path' => 'images/menu/nasi-solok.webp',
                        'is_signature' => false,
                        'is_spicy' => false,
                        'spice_level' => 0,
                    ],
                ],
            ],
            [
                'slug' => 'sambal',
                'name' => 'Sambal',
                'description' => 'Digiling kasar di batu setiap pagi tanpa pengawet, hanya cabai, bawang, tomat, dan minyak hangat.',
                'icon_path' => null,
                'sort_order' => 5,
                'items' => [
                    [
                        'slug' => 'sambal-lado-mudo',
                        'name' => 'Sambal Ijo (Lado Mudo)',
                        'subtitle' => 'Giling batu kasar · Cabai hijau Bukittinggi',
                        'description' => 'Cabai hijau besar, tomat hijau, dan bawang merah dikukus sebentar lalu digiling kasar dan disiram minyak kelapa panas.',
                        'price' => 10000,
                        'image_path' => 'images/menu/sambal-ijo.webp',
                        'is_signature' => true,
                        'is_spicy' => true,
                        'spice_level' => 2,
                    ],
                    [
                        'slug' => 'sambal-lado-merah',
                        'name' => 'Sambal Lado Merah Giling Batu',
                        'subtitle' => 'Cabai merah keriting · Jeruk nipis',
                        'description' => 'Cabai merah keriting ditumbuk kasar bersama bawang merah, ditumis singkat dengan sedikit perasan jeruk nipis.',
                        'price' => 10000,
                        'image_path' => 'images/menu/sambal-merah.webp',
                        'is_signature' => false,
                        'is_spicy' => true,
                        'spice_level' => 3,
                    ],
                    [
                        'slug' => 'kerupuk-jangek-kuah',
                        'name' => 'Kerupuk Jangek (Kulit Sapi)',
                        'subtitle' => 'Renyah · Cocok disiram kuah gulai',
                        'description' => 'Kerupuk kulit sapi asli Bukittinggi yang tebal dan garing, paling nikmat disantap bersama kuah gulai hangat.',
                        'price' => 14000,
                        'image_path' => 'images/menu/kerupuk-jangek.webp',
                        'is_signature' => false,
                        'is_spicy' => false,
                        'spice_level' => 0,
                    ],
                ],
            ],
            [
                'slug' => 'minuman',
                'name' => 'Minuman',
                'description' => 'Seduhan hangat dan segar khas ranah Minang untuk menutup santapan rempah.',
                'icon_path' => null,
                'sort_order' => 6,
                'items' => [
                    [
                        'slug' => 'teh-talua-asli-minang',
                        'name' => 'Teh Talua Asli Minang',
                        'subtitle' => 'Kuning telur kampung · Gula aren · Jeruk nipis',
                        'description' => 'Kuning telur ayam kampung dikocok hingga kental berbusa bersama gula aren, dituangi seduhan teh hitam pekat dan jeruk nipis.',
                        'price' => 24000,
                        'image_path' => 'images/menu/teh-talua.webp',
                        'is_signature' => true,
                        'is_spicy' => false,
                        'spice_level' => 0,
                    ],
                    [
                        'slug' => 'kopi-kawa-daun',
                        'name' => 'Kopi Kawa Daun',
                        'subtitle' => 'Daun kopi sangrai · Tanah Datar',
                        'description' => 'Seduhan daun kopi kering yang disangrai berjam-jam, beraroma kayu manis lembut dan tidak sepahit biji kopi.',
                        'price' => 20000,
                        'image_path' => 'images/menu/kopi-kawa.webp',
                        'is_signature' => false,
                        'is_spicy' => false,
                        'spice_level' => 0,
                    ],
                    [
                        'slug' => 'es-teh-tarik-kayu-manis',
                        'name' => 'Es Teh Tarik Kayu Manis',
                        'subtitle' => 'Teh pekat · Kayu manis Padang',
                        'description' => 'Teh hitam seduhan pekat ditarik bersama susu hingga berbusa halus dengan sentuhan kayu manis lokal.',
                        'price' => 18000,
                        'image_path' => 'images/menu/teh-tarik.webp',
                        'is_signature' => false,
                        'is_spicy' => false,
                        'spice_level' => 0,
                    ],
                    [
                        'slug' => 'jeruk-nipis-hangat-es',
                        'name' => 'Jeruk Nipis Peras (Hangat / Es)',
                        'subtitle' => 'Perasan segar · Gula cair terpisah',
                        'description' => 'Perasan jeruk nipis segar untuk membersihkan langit-langit setelah menyantap gulai dan rendang.',
                        'price' => 14000,
                        'image_path' => 'images/menu/jeruk-nipis.webp',
                        'is_signature' => false,
                        'is_spicy' => false,
                        'spice_level' => 0,
                    ],
                ],
            ],
        ];

        foreach ($categories as $catData) {
            $items = $catData['items'];
            unset($catData['items']);

            $category = Category::query()->updateOrCreate(
                ['slug' => $catData['slug']],
                $catData
            );

            foreach ($items as $index => $itemData) {
                MenuItem::query()->updateOrCreate(
                    ['slug' => $itemData['slug']],
                    array_merge($itemData, [
                        'category_id' => $category->id,
                        'sort_order' => $index + 1,
                        'is_available' => true,
                    ])
                );
            }
        }
    }
}
