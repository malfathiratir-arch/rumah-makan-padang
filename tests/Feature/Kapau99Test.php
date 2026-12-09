<?php

namespace Tests\Feature;

use App\Livewire\CheckoutFlow;
use App\Livewire\MenuBrowser;
use App\Mail\VerificationOtpMail;
use App\Models\DiningTable;
use App\Models\EmailOtp;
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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class Kapau99Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Isolasi tes agar tidak memakai kredensial Mailjet/Brevo/GAS asli dari .env lokal
        config()->set('services.mailjet.api_key', null);
        config()->set('services.mailjet.secret_key', null);
        config()->set('services.gas_mail.url', null);
        config()->set('services.gas_mail.secret', null);
        config()->set('services.brevo.api_key', null);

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
        $this->get('/masuk')->assertOk()->assertSee('Lanjutkan dengan Google');
        $this->get('/pesan')->assertRedirect('/masuk');
        $this->get('/reservasi')->assertOk()->assertSee('Denah Ruang Makan');
    }

    public function test_customer_register_at_masuk_requires_two_step_gmail_otp_verification(): void
    {
        Mail::fake();

        $rendang = MenuItem::query()->where('slug', 'rendang-daging-kapau')->firstOrFail();

        $response = $this->withSession([
            'kapau99_cart' => [$rendang->id => ['quantity' => 2, 'note' => 'Kuah pisah']],
        ])->post('/daftar', [
            'name' => 'Fajar Nugroho',
            'email' => 'fajar@gmail.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'redirect' => '/pesan',
        ]);

        // Langkah 1 -> diarahkan ke Langkah 2 (/verifikasi-email), TETAPI akun BELUM dibuat & BELUM login!
        $response->assertRedirect('/verifikasi-email');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'fajar@gmail.com']);

        // Jika coba langsung buka /pesan lewat URL sebelum verifikasi OTP -> tetap ditolak ke /masuk!
        $this->get('/pesan')->assertRedirect('/masuk');

        // Ambil kode 6 digit dari email yang dikirim
        $capturedCode = null;
        Mail::assertSent(VerificationOtpMail::class, function (VerificationOtpMail $mail) use (&$capturedCode) {
            if ($mail->hasTo('fajar@gmail.com') && $mail->purpose === EmailOtp::PURPOSE_REGISTER) {
                $capturedCode = $mail->code;

                return true;
            }

            return false;
        });
        $this->assertNotNull($capturedCode);

        // Kode salah ditolak -> akun tetap BELUM dibuat & tetap guest
        $this->post('/verifikasi-email', ['code' => '000000'])->assertSessionHasErrors(['code']);
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'fajar@gmail.com']);

        // Kode benar -> BARU akun dibuat, terverifikasi, otomatis login, keranjang utuh, dan diarahkan ke /pesan
        $this->post('/verifikasi-email', ['code' => $capturedCode])->assertRedirect('/pesan');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'fajar@gmail.com']);
        $this->assertNotNull(auth()->user()->email_verified_at);
        $this->assertTrue(Hash::check('rahasia123', auth()->user()->password));
        $this->assertSame(2, app(CartService::class)->summary()['total_portions']);
        $this->get('/pesan')->assertOk()->assertSee('Pemesanan Langsung');
    }

    public function test_forgot_password_verifies_gmail_otp_and_resets_password(): void
    {
        Mail::fake();

        $customer = User::query()->create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@gmail.com',
            'password' => 'sandi-lama-123',
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        $this->get('/lupa-sandi')->assertOk()->assertSee('Lupa Kata Sandi');

        $this->post('/lupa-sandi', ['email' => 'dewi@gmail.com'])
            ->assertRedirect('/reset-sandi');

        $resetCode = null;
        Mail::assertSent(VerificationOtpMail::class, function (VerificationOtpMail $mail) use (&$resetCode) {
            if ($mail->hasTo('dewi@gmail.com') && $mail->purpose === EmailOtp::PURPOSE_RESET_PASSWORD) {
                $resetCode = $mail->code;

                return true;
            }

            return false;
        });
        $this->assertNotNull($resetCode);

        // Kode OTP salah gagal reset
        $this->post('/reset-sandi', [
            'email' => 'dewi@gmail.com',
            'code' => '999999',
            'password' => 'sandi-baru-456',
            'password_confirmation' => 'sandi-baru-456',
        ])->assertSessionHasErrors(['code']);

        // Kode OTP benar berhasil ubah kata sandi & bisa login dengan sandi baru
        $this->post('/reset-sandi', [
            'email' => 'dewi@gmail.com',
            'code' => $resetCode,
            'password' => 'sandi-baru-456',
            'password_confirmation' => 'sandi-baru-456',
        ])->assertRedirect('/masuk');

        $this->assertTrue(Hash::check('sandi-baru-456', $customer->fresh()->password));
    }

    public function test_email_otp_sends_via_brevo_https_api_when_configured(): void
    {
        config()->set('services.brevo.api_key', 'xkeysib-test-key');
        config()->set('mail.from.address', 'malfathiratir@gmail.com');
        config()->set('mail.from.name', 'KAPAU 99');

        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::response(['messageId' => '<msg-123@brevo>'], 201),
        ]);

        $result = app(\App\Services\EmailOtpService::class)->issueAndSend(
            'pembeli@gmail.com',
            EmailOtp::PURPOSE_REGISTER,
            'Pembeli Uji',
            false
        );

        $this->assertTrue($result['ok']);
        $this->assertTrue($result['mailer_live']);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.brevo.com/v3/smtp/email'
                && $request->header('api-key')[0] === 'xkeysib-test-key'
                && $request['sender']['email'] === 'malfathiratir@gmail.com'
                && $request['to'][0]['email'] === 'pembeli@gmail.com';
        });
    }

    public function test_email_otp_sends_via_google_apps_script_webhook_when_configured(): void
    {
        config()->set('services.gas_mail.url', 'https://script.google.com/macros/s/test-deploy-id/exec');
        config()->set('services.gas_mail.secret', 'k99-test-secret');

        Http::fake([
            'https://script.google.com/macros/s/test-deploy-id/exec' => Http::response(['ok' => true], 200),
        ]);

        $result = app(\App\Services\EmailOtpService::class)->issueAndSend(
            'tamu@gmail.com',
            EmailOtp::PURPOSE_RESET_PASSWORD,
            'Tamu Kapau',
            false
        );

        $this->assertTrue($result['ok']);
        $this->assertTrue($result['mailer_live']);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://script.google.com/macros/s/test-deploy-id/exec'
                && $request['secret'] === 'k99-test-secret'
                && $request['to'] === 'tamu@gmail.com'
                && str_contains((string) $request['subject'], 'Kode Reset Kata Sandi KAPAU 99');
        });
    }

    public function test_email_otp_sends_via_mailjet_api_v31_when_configured(): void
    {
        config()->set('services.mailjet.api_key', 'mj-pub-123');
        config()->set('services.mailjet.secret_key', 'mj-sec-456');
        config()->set('mail.from.address', 'malfathiratir@gmail.com');
        config()->set('mail.from.name', 'KAPAU 99');

        Http::fake([
            'https://api.mailjet.com/v3.1/send' => Http::response([
                'Messages' => [['Status' => 'success']],
            ], 200),
        ]);

        $result = app(\App\Services\EmailOtpService::class)->issueAndSend(
            'pelanggan@gmail.com',
            EmailOtp::PURPOSE_REGISTER,
            'Pelanggan Baru',
            false
        );

        $this->assertTrue($result['ok']);
        $this->assertTrue($result['mailer_live']);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://api.mailjet.com/v3.1/send'
                && $request['Messages'][0]['From']['Email'] === 'malfathiratir@gmail.com'
                && $request['Messages'][0]['To'][0]['Email'] === 'pelanggan@gmail.com';
        });
    }

    public function test_all_four_tables_have_four_seats_capacity(): void
    {
        $tables = DiningTable::query()->orderBy('code')->get();

        $this->assertCount(4, $tables);
        foreach ($tables as $table) {
            $this->assertSame(4, $table->capacity, "Meja {$table->code} harus berkapasitas 4 kursi.");
        }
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
            'delivery_address' => 'Jl. Raya Puncak KM 79, Cisarua, Bogor',
        ]);
    }

    public function test_delivery_is_allowed_when_meeting_portion_or_amount_threshold(): void
    {
        $rendang = MenuItem::query()->where('slug', 'rendang-daging-kapau')->firstOrFail();
        $cart = app(CartService::class);
        $cart->add($rendang->id, 20, 'Kuah dipisah');

        $this->assertTrue($cart->summary()['is_delivery_eligible']);

        $order = app(OrderService::class)->createFromCart([
            'order_type' => Order::TYPE_DELIVERY,
            'customer_name' => 'Villa Cisarua',
            'whatsapp_number' => '085211527903',
            'pickup_time' => '12:00 WIB',
            'delivery_address' => 'Jl. Raya Puncak KM 80, Leuwimalang, Cisarua',
            'notes' => 'Bungkus terpisah per kotak',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_type' => Order::TYPE_DELIVERY,
            'total_portions' => 20,
        ]);
        $this->assertStringContainsString('Kuah dipisah', (string) $order->notes);
    }

    public function test_checkout_requires_google_login_before_submitting_order(): void
    {
        $rendang = MenuItem::query()->where('slug', 'rendang-daging-kapau')->firstOrFail();
        app(CartService::class)->add($rendang->id, 2);

        // Tamu belum login wajib ditolak saat submitOrder
        Livewire::test(CheckoutFlow::class)
            ->set('customer_name', 'Tamu Tanpa Login')
            ->set('whatsapp_number', '085211527903')
            ->call('submitOrder')
            ->assertHasErrors(['auth']);

        $this->assertSame(0, Order::query()->count());

        // Pelanggan login via akun Google berhasil membuat pesanan dan tercatat user_id-nya
        $customer = User::query()->create([
            'name' => 'Aulia Rahman',
            'email' => 'aulia@example.com',
            'google_id' => 'google-sub-12345',
            'password' => 'secret-random-pass',
            'is_admin' => false,
            'email_verified_at' => now(),
        ]);

        Livewire::actingAs($customer)
            ->test(CheckoutFlow::class)
            ->assertSet('customer_name', 'Aulia Rahman')
            ->set('whatsapp_number', '085211527903')
            ->call('submitOrder')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'user_id' => $customer->id,
            'customer_name' => 'Aulia Rahman',
            'total_portions' => 2,
        ]);
    }

    public function test_google_oauth_callback_logs_in_customer_and_preserves_cart(): void
    {
        config()->set('services.google.client_id', 'test-client-id');
        config()->set('services.google.client_secret', 'test-client-secret');

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-access-token',
                'token_type' => 'Bearer',
            ], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-998877',
                'email' => 'pelanggan@gmail.com',
                'name' => 'Rina Kartika',
                'picture' => 'https://example.com/avatar.jpg',
            ], 200),
        ]);

        $rendang = MenuItem::query()->where('slug', 'rendang-daging-kapau')->firstOrFail();

        $response = $this->withSession([
            'kapau99_cart' => [$rendang->id => ['quantity' => 3, 'note' => 'Pedas sedang']],
            'google_oauth_state' => 'state-token-xyz',
            'google_auth_intended' => '/pesan',
        ])->get('/auth/google/callback?state=state-token-xyz&code=auth-code-123');

        $response->assertRedirect('/pesan');
        $this->assertAuthenticated();
        $this->assertFalse(auth()->user()->is_admin);
        $this->assertSame('Rina Kartika', auth()->user()->name);
        $this->assertSame(3, app(CartService::class)->summary()['total_portions']);

        // Pelanggan Google tidak boleh masuk /admin dan /admin/login tidak boleh infinite redirect
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_grab_style_menu_browser_modal_and_quick_add(): void
    {
        $rendang = MenuItem::query()->where('slug', 'rendang-daging-kapau')->firstOrFail();

        Livewire::test(MenuBrowser::class)
            ->call('selectOrderType', Order::TYPE_DINE_IN)
            ->assertSet('orderType', Order::TYPE_DINE_IN)
            ->call('openItemModal', $rendang->id)
            ->assertSet('modalItemId', $rendang->id)
            ->call('incrementModalQty')
            ->assertSet('modalQuantity', 2)
            ->set('modalNote', 'Sambal hijau dipisah')
            ->call('saveModalItem')
            ->assertSet('modalItemId', null);

        $summary = app(CartService::class)->summary();
        $this->assertSame(2, $summary['total_portions']);
        $this->assertSame('Sambal hijau dipisah', $summary['items']->first()['note']);
    }

    public function test_reservation_prevents_double_booking_and_suggests_nearest_slot(): void
    {
        $service = app(ReservationService::class);
        $tomorrow = now()->addDay()->toDateString();
        $tables = DiningTable::query()->orderBy('code')->get();

        // Pesan seluruh 4 meja (masing-masing 4 kursi) pada slot 19:00 besok
        foreach ($tables as $idx => $table) {
            $rsv = $service->createReservation([
                'reservation_date' => $tomorrow,
                'time_slot' => '19:00',
                'guest_count' => 4,
                'table_id' => $table->id,
                'customer_name' => 'Tamu '.$idx,
                'whatsapp_number' => '08111111111'.$idx,
            ]);
            $this->assertNotEmpty($rsv->booking_code);
        }

        // Semua 4 meja penuh di slot 19:00 besok -> harus muncul saran slot terdekat
        $availability = $service->getAvailability($tomorrow, '19:00', 4);
        $this->assertTrue($availability['all_full']);
        $this->assertSame(4, $availability['max_capacity']);
        $this->assertNotEmpty($availability['nearest_slots']);

        // Percobaan double booking meja & slot yang sama harus gagal
        $this->expectException(ValidationException::class);

        $service->createReservation([
            'reservation_date' => $tomorrow,
            'time_slot' => '19:00',
            'guest_count' => 4,
            'table_id' => $tables->first()->id,
            'customer_name' => 'Tamu Ganda',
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

    public function test_admin_realtime_notification_feed_and_token_polling(): void
    {
        $this->getJson('/admin/api/notifications')->assertUnauthorized();
        $this->getJson('/api/admin-alerts/poll?token=invalid-short')->assertUnauthorized();

        $admin = User::query()->where('email', 'admin@kapau99.test')->firstOrFail();

        // 1. Admin membuka feed notifikasi -> otomatis mendapat persistent device_token
        $initial = $this->actingAs($admin)
            ->getJson('/admin/api/notifications')
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->json();

        $this->assertNotEmpty($initial['device_token']);
        $baselineOrderId = (int) $initial['latest_order_id'];

        // 2. Pelanggan membuat pesanan baru
        $rendang = MenuItem::query()->where('slug', 'rendang-daging-kapau')->firstOrFail();
        app(CartService::class)->add($rendang->id, 3);
        $order = app(OrderService::class)->createFromCart([
            'order_type' => Order::TYPE_PICKUP,
            'customer_name' => 'Rizky Pratama',
            'whatsapp_number' => '085211527903',
            'pickup_time' => 'Secepatnya',
        ]);

        // 3. Background Android Service polling dengan device_token menerima pesanan baru tsb
        $poll = $this->getJson('/api/admin-alerts/poll?token='.$initial['device_token'].'&since_order_id='.$baselineOrderId)
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('new_orders_count', 1)
            ->assertJsonPath('fresh_orders.0.id', $order->id)
            ->assertJsonPath('fresh_orders.0.customer_name', 'Rizky Pratama')
            ->json();

        $this->assertSame($order->order_number, $poll['fresh_orders'][0]['order_number']);
    }

    public function test_google_oauth_app_callback_handoff_and_one_time_exchange(): void
    {
        config()->set('services.google.client_id', 'test-client-id');
        config()->set('services.google.client_secret', 'test-client-secret');

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-access-token',
                'token_type' => 'Bearer',
            ], 200),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'google-app-554433',
                'email' => 'hp-pelanggan@gmail.com',
                'name' => 'Dina Marlina',
            ], 200),
        ]);

        $callback = $this->withSession([
            'google_oauth_state' => 'state-app-123',
            'google_auth_intended' => '/pesan',
            'google_auth_app_callback' => true,
        ])->get('/auth/google/callback?state=state-app-123&code=code-app-999');

        $location = (string) $callback->headers->get('Location');
        $this->assertStringStartsWith('kapau99://auth/callback?token=', $location);

        parse_str((string) parse_url($location, PHP_URL_QUERY), $query);
        $this->assertNotEmpty($query['token']);

        // Logout dari sesi browser pertama lalu tukar token sekali pakai di sesi WebView APK
        auth()->logout();
        $this->get('/auth/app-exchange?token='.$query['token'])->assertRedirect('/pesan');
        $this->assertAuthenticated();
        $this->assertSame('Dina Marlina', auth()->user()->name);

        // Token yang sama tidak boleh bisa dipakai dua kali
        auth()->logout();
        $this->get('/auth/app-exchange?token='.$query['token'])->assertRedirect('/masuk');
        $this->assertGuest();
    }

    public function test_apps_hub_page_loads_and_serves_apk_when_present(): void
    {
        $this->get('/aplikasi')
            ->assertOk()
            ->assertSee('All-in-One')
            ->assertSee('Unduh APK')
            ->assertSee('Mode Pelanggan')
            ->assertSee('Mode Pengelola');

        $unified = $this->get('/unduh/apk')->assertOk();
        $this->assertStringContainsString('application/vnd.android.package-archive', (string) $unified->headers->get('Content-Type'));

        // Backward-compatible URLs tetap mengunduh APK terpadu
        $legacyAdmin = $this->get('/unduh/apk/admin')->assertOk();
        $this->assertStringContainsString('application/vnd.android.package-archive', (string) $legacyAdmin->headers->get('Content-Type'));
    }

    public function test_admin_can_bulk_create_toggle_and_delete_selected_or_all_menu_items(): void
    {
        $admin = User::query()->where('email', 'admin@kapau99.test')->firstOrFail();
        $categoryId = (int) \App\Models\Category::query()->firstOrFail()->id;
        $initialCount = MenuItem::query()->count();

        // 1. Tambah 3 hidangan sekaligus (termasuk 2 nama sama untuk uji slug unik & deskripsi opsional)
        $this->actingAs($admin)
            ->post('/admin/menu/bulk', [
                'items' => [
                    [
                        'category_id' => $categoryId,
                        'name' => 'Gulai Otak Kapau',
                        'price' => 38000,
                        'description' => '',
                        'is_signature' => '1',
                        'is_spicy' => '1',
                        'spice_level' => 2,
                        'is_available' => '1',
                        'sort_order' => 1,
                    ],
                    [
                        'category_id' => $categoryId,
                        'name' => 'Gulai Otak Kapau',
                        'price' => 42000,
                        'subtitle' => 'Porsi Jumbo',
                        'is_available' => '1',
                    ],
                    [
                        'category_id' => $categoryId,
                        'name' => 'Paru Goreng Balado',
                        'price' => 34000,
                        'is_spicy' => '1',
                        'spice_level' => 3,
                        'is_available' => '1',
                    ],
                ],
            ])
            ->assertRedirect('/admin/menu')
            ->assertSessionHas('status');

        $this->assertSame($initialCount + 3, MenuItem::query()->count());
        $created = MenuItem::query()->whereIn('name', ['Gulai Otak Kapau', 'Paru Goreng Balado'])->orderBy('id')->get();
        $this->assertCount(3, $created);
        $this->assertSame('gulai-otak-kapau', $created[0]->slug);
        $this->assertSame('gulai-otak-kapau-2', $created[1]->slug);
        $this->assertNotEmpty($created[0]->description);

        $twoIds = [$created[0]->id, $created[1]->id];

        // 2. Nonaktifkan 2 hidangan terpilih sekaligus
        $this->actingAs($admin)
            ->post('/admin/menu/bulk-action', [
                'action' => 'mark_unavailable',
                'ids' => $twoIds,
            ])
            ->assertRedirect('/admin/menu');

        $this->assertFalse((bool) MenuItem::query()->find($twoIds[0])->is_available);
        $this->assertFalse((bool) MenuItem::query()->find($twoIds[1])->is_available);

        // 3. Hapus 2 hidangan terpilih sekaligus
        $this->actingAs($admin)
            ->post('/admin/menu/bulk-action', [
                'action' => 'delete_selected',
                'ids' => $twoIds,
            ])
            ->assertRedirect('/admin/menu');

        $this->assertSame($initialCount + 1, MenuItem::query()->count());

        // 4. Hapus seluruh daftar menu sekaligus -> halaman publik harus tetap aman (HTTP 200)
        $this->actingAs($admin)
            ->post('/admin/menu/bulk-action', [
                'action' => 'delete_all',
            ])
            ->assertRedirect('/admin/menu');

        $this->assertSame(0, MenuItem::query()->count());
        $this->get('/')->assertOk()->assertSee('0 Hidangan');
        $this->get('/menu')->assertOk();
    }
}
