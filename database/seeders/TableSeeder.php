<?php

namespace Database\Seeders;

use App\Models\DiningTable;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            [
                'code' => 'M-01',
                'name' => 'Meja Jendela',
                'capacity' => 2,
                'zone' => 'Tepi Jendela',
                'pos_x' => -2.60,
                'pos_z' => -1.75,
                'is_active' => true,
                'notes' => 'Tenang menghadap taman luar, pas untuk berdua.',
            ],
            [
                'code' => 'M-02',
                'name' => 'Meja Gonjong I',
                'capacity' => 4,
                'zone' => 'Ruang Utama',
                'pos_x' => 2.20,
                'pos_z' => -1.75,
                'is_active' => true,
                'notes' => 'Dekat etalase gulai dan lampu gantung kuningan.',
            ],
            [
                'code' => 'M-03',
                'name' => 'Meja Gonjong II',
                'capacity' => 4,
                'zone' => 'Ruang Utama',
                'pos_x' => -2.20,
                'pos_z' => 1.85,
                'is_active' => true,
                'notes' => 'Ruang tengah bernuansa kayu jati hangat.',
            ],
            [
                'code' => 'M-04',
                'name' => 'Meja Gadang',
                'capacity' => 6,
                'zone' => 'Sudut Keluarga',
                'pos_x' => 2.35,
                'pos_z' => 1.85,
                'is_active' => true,
                'notes' => 'Meja panjang untuk keluarga atau jamuan rekan kerja.',
            ],
        ];

        foreach ($tables as $table) {
            DiningTable::query()->updateOrCreate(
                ['code' => $table['code']],
                $table
            );
        }
    }
}
