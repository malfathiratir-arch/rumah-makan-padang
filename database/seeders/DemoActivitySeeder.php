<?php

namespace Database\Seeders;

use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Reservation;
use Illuminate\Database\Seeder;

class DemoActivitySeeder extends Seeder
{
    public function run(): void
    {
        if (Order::query()->exists() || Reservation::query()->exists()) {
            return;
        }

        $rendang = MenuItem::query()->where('slug', 'rendang-daging-kapau')->first();
        $dendeng = MenuItem::query()->where('slug', 'dendeng-batokok-lado-mudo')->first();
        $gulaiNangka = MenuItem::query()->where('slug', 'gulai-nangka-kapau')->first();
        $nasi = MenuItem::query()->where('slug', 'nasi-putih-beras-solok')->first();
        $tehTalua = MenuItem::query()->where('slug', 'teh-talua-asli-minang')->first();

        if ($rendang && $gulaiNangka && $nasi) {
            $order1 = Order::query()->create([
                'order_number' => 'K99-'.now()->format('Ymd').'-0001',
                'order_type' => Order::TYPE_PICKUP,
                'customer_name' => 'Raka Pradana',
                'whatsapp_number' => '081288441209',
                'pickup_time' => '12:30 WIB · Hari ini',
                'notes' => 'Kuah gulai dipisah, sambal ijo agak banyak.',
                'total_portions' => 5,
                'total_amount' => ($rendang->price * 2) + $gulaiNangka->price + ($nasi->price * 2),
                'status' => Order::STATUS_PROCESSING,
            ]);

            $order1->items()->createMany([
                [
                    'menu_item_id' => $rendang->id,
                    'item_name' => $rendang->name,
                    'unit_price' => $rendang->price,
                    'quantity' => 2,
                    'subtotal' => $rendang->price * 2,
                ],
                [
                    'menu_item_id' => $gulaiNangka->id,
                    'item_name' => $gulaiNangka->name,
                    'unit_price' => $gulaiNangka->price,
                    'quantity' => 1,
                    'subtotal' => $gulaiNangka->price,
                ],
                [
                    'menu_item_id' => $nasi->id,
                    'item_name' => $nasi->name,
                    'unit_price' => $nasi->price,
                    'quantity' => 2,
                    'subtotal' => $nasi->price * 2,
                ],
            ]);
        }

        if ($dendeng && $tehTalua && $nasi) {
            $order2 = Order::query()->create([
                'order_number' => 'K99-'.now()->format('Ymd').'-0002',
                'order_type' => Order::TYPE_DINE_IN,
                'customer_name' => 'Siti Aisyah Mahendra',
                'whatsapp_number' => '081319904411',
                'pickup_time' => '13:15 WIB · Hari ini',
                'notes' => 'Teh talua gula sedang.',
                'total_portions' => 4,
                'total_amount' => ($dendeng->price * 2) + $tehTalua->price + $nasi->price,
                'status' => Order::STATUS_COMPLETED,
            ]);

            $order2->items()->createMany([
                [
                    'menu_item_id' => $dendeng->id,
                    'item_name' => $dendeng->name,
                    'unit_price' => $dendeng->price,
                    'quantity' => 2,
                    'subtotal' => $dendeng->price * 2,
                ],
                [
                    'menu_item_id' => $tehTalua->id,
                    'item_name' => $tehTalua->name,
                    'unit_price' => $tehTalua->price,
                    'quantity' => 1,
                    'subtotal' => $tehTalua->price,
                ],
                [
                    'menu_item_id' => $nasi->id,
                    'item_name' => $nasi->name,
                    'unit_price' => $nasi->price,
                    'quantity' => 1,
                    'subtotal' => $nasi->price,
                ],
            ]);
        }

        // Reservasi contoh pada besok slot 19:00 di Meja M-02 supaya langsung terlihat demo status terisi di denah 3D
        $table2 = DiningTable::query()->where('code', 'M-02')->first();
        if ($table2) {
            Reservation::query()->create([
                'booking_code' => 'RSV-'.now()->format('Ymd').'-0001',
                'table_id' => $table2->id,
                'reservation_date' => now()->toDateString(),
                'time_slot' => '19:00',
                'duration_minutes' => 90,
                'guest_count' => 4,
                'customer_name' => 'Hendra Wijaya',
                'whatsapp_number' => '08119283746',
                'notes' => 'Makan malam keluarga.',
                'status' => Reservation::STATUS_CONFIRMED,
            ]);
        }
    }
}
