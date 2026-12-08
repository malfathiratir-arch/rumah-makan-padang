<?php

namespace Tests\Feature;

use App\Models\DiningTable;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\ReservationService;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\CategoryAndMenuSeeder;
use Database\Seeders\SettingSeeder;
use Database\Seeders\TableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class Kapau99Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            AdminUserSeeder::class,
            SettingSeeder::class,
            CategoryAndMenuSeeder::class,
            TableSeeder::class,
        ]);
    }

    public function test_public_pages_render_without_errors(): void
    {
        $this->get('/')->assertOk()->assertSee('KAPAU 99');
        $this->get('/menu')->assertOk()->assertSee('Rendang Daging Kapau');
        $this->get('/pesan')->assertOk()->assertSee('Pemesanan Langsung');
        $this->get('/reservasi')->assertOk()->assertSee('Denah Ruang Makan');
    }

    public function test_delivery_is_rejected_below_large_order_threshold(): void
    {
        $rendang = MenuItem::query()->where('slug', 'rendang-daging-kapau')->firstOrFail();
        $cart = app(CartService::class);
        $cart->add($rendang->id, 2);

        $this->assertFalse($cart->summary()['is_delivery_eligible']);

        $this->expectException(ValidationException::class);

        app(OrderService::class)->createFromCart([
            'order_type' => Order::TYPE_DELIVERY,
            'customer_name' => 'Tamu Uji',
            'whatsapp_number' => '081234567890',
            'pickup_time' => '12:00 WIB',
            'delivery_address' => 'Jl. Sudirman No. 10 Jakarta',
        ]);
    }

    public function test_delivery_is_allowed_when_meeting_portion_or_amount_threshold(): void
    {
        $rendang = MenuItem::query()->where('slug', 'rendang-daging-kapau')->firstOrFail();
        $cart = app(CartService::class);
        $cart->add($rendang->id, 20);

        $this->assertTrue($cart->summary()['is_delivery_eligible']);

        $order = app(OrderService::class)->createFromCart([
            'order_type' => Order::TYPE_DELIVERY,
            'customer_name' => 'Kantor Wijaya',
            'whatsapp_number' => '081234567890',
            'pickup_time' => '12:00 WIB',
            'delivery_address' => 'Jl. Wijaya II No. 88, Kebayoran Baru',
            'notes' => 'Bungkus terpisah per kotak',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_type' => Order::TYPE_DELIVERY,
            'total_portions' => 20,
        ]);
    }

    public function test_reservation_prevents_double_booking_and_suggests_nearest_slot(): void
    {
        $service = app(ReservationService::class);
        $tomorrow = now()->addDay()->toDateString();
        $table6 = DiningTable::query()->where('capacity', 6)->firstOrFail();

        $first = $service->createReservation([
            'reservation_date' => $tomorrow,
            'time_slot' => '19:00',
            'guest_count' => 6,
            'table_id' => $table6->id,
            'customer_name' => 'Tamu Pertama',
            'whatsapp_number' => '081111111111',
        ]);

        $this->assertNotEmpty($first->booking_code);

        // Semua meja berkapasitas 6 penuh di slot 19:00 besok -> harus ada saran slot terdekat
        $availability = $service->getAvailability($tomorrow, '19:00', 6);
        $this->assertTrue($availability['all_full']);
        $this->assertNotEmpty($availability['nearest_slots']);

        // Percobaan double booking meja & slot yang sama harus gagal
        $this->expectException(ValidationException::class);

        $service->createReservation([
            'reservation_date' => $tomorrow,
            'time_slot' => '19:00',
            'guest_count' => 6,
            'table_id' => $table6->id,
            'customer_name' => 'Tamu Kedua',
            'whatsapp_number' => '082222222222',
        ]);
    }

    public function test_admin_routes_are_protected_and_accessible_after_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::query()->where('email', 'admin@kapau99.test')->firstOrFail();

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Ikhtisar Hari Ini');
        $this->actingAs($admin)->get('/admin/menu')->assertOk()->assertSee('Rendang Daging Kapau');
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->actingAs($admin)->get('/admin/reservations')->assertOk()->assertSee('M-01');
        $this->actingAs($admin)->get('/admin/settings')->assertOk()->assertSee('Batas Minimum Pesanan Besar');
    }
}
