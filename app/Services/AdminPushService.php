<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Reservation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AdminPushService
{
    public static function topic(): string
    {
        return 'kapau99-live-'.substr(
            hash_hmac('sha256', 'kapau99-ntfy-admin-topic', (string) config('app.key')),
            0,
            28
        );
    }

    public function broadcastOrder(Order $order): bool
    {
        $order->loadMissing('items');

        return $this->publish([
            'type' => 'order',
            'id' => $order->id,
            'title' => 'Pesanan Baru '.$order->order_number,
            'body' => sprintf(
                '%s · %d porsi (%s) — %s',
                $order->customer_name,
                $order->total_portions,
                $order->formatted_total,
                $order->type_label
            ),
            'url' => '/admin/orders/'.$order->id,
        ]);
    }

    public function broadcastReservation(Reservation $reservation): bool
    {
        $reservation->loadMissing('table');

        return $this->publish([
            'type' => 'reservation',
            'id' => $reservation->id,
            'title' => 'Reservasi Baru '.$reservation->booking_code,
            'body' => sprintf(
                '%s (%d tamu) · %s · %s WIB',
                $reservation->customer_name,
                $reservation->guest_count,
                $reservation->table?->code ?? '-',
                $reservation->time_slot
            ),
            'url' => '/admin/reservations',
        ]);
    }

    public function broadcastTest(): bool
    {
        return $this->publish([
            'type' => 'test',
            'id' => time(),
            'title' => 'Tes Alarm KAPAU 99',
            'body' => 'Push real-time berhasil masuk ke HP Anda walau layar mati!',
            'url' => '/admin/orders',
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function publish(array $payload): bool
    {
        if (app()->runningUnitTests()) {
            return true;
        }

        try {
            $http = Http::timeout(4)
                ->withHeaders([
                    'Title' => (string) ($payload['title'] ?? 'KAPAU 99'),
                    'Priority' => '5',
                ]);

            if (PHP_OS_FAMILY === 'Windows' && ini_get('curl.cainfo') === '' && is_file('C:\\laragon\\etc\\ssl\\cacert.pem')) {
                $http = $http->withOptions(['verify' => 'C:\\laragon\\etc\\ssl\\cacert.pem']);
            }

            $response = $http
                ->withBody(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}', 'text/plain')
                ->post('https://ntfy.sh/'.self::topic());

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning('AdminPushService publish failed: '.$e->getMessage());

            return false;
        }
    }
}
