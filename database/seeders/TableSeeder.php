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
                'capacity' => 4,
                'zone' => 'Tepi Jendela',
                'pos_x' => -2.40,
                'pos_z' => -1.75,
                'is_active' => true,
                'notes' => 'Menghadap udara sejuk Puncak, 4 kursi kayu jati.',
            ],
            [
                'code' => 'M-02',
                'name' => 'Meja Gonjong I',
                'capacity' => 4,
                'zone' => 'Ruang Utama',
                'pos_x' => 2.40,
                'pos_z' => -1.75,
                'is_active' => true,
                'notes' => 'Dekat etalase gulai dan lampu gantung kuningan, 4 kursi.',
            ],
            [
                'code' => 'M-03',
                'name' => 'Meja Gonjong II',
                'capacity' => 4,
                'zone' => 'Ruang Utama',
                'pos_x' => -2.40,
                'pos_z' => 1.85,
                'is_active' => true,
                'notes' => 'Ruang tengah bernuansa kayu jati hangat, 4 kursi.',
            ],
            [
                'code' => 'M-04',
                'name' => 'Meja Gadang',
                'capacity' => 4,
                'zone' => 'Sudut Keluarga',
                'pos_x' => 2.40,
                'pos_z' => 1.85,
                'is_active' => true,
                'notes' => 'Sudut tenang untuk keluarga atau rekan, 4 kursi.',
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
