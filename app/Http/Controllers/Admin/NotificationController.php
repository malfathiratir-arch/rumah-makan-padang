<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use App\Services\AdminPushService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Live notification feed for authenticated Admin web panel & Admin APK WebView.
     */
    public function feed(Request $request): JsonResponse
    {
        /** @var User $admin */
        $admin = $request->user();
        $sinceOrderId = $request->query->has('since_order_id') ? max(0, (int) $request->query('since_order_id')) : null;
        $sinceReservationId = $request->query->has('since_reservation_id') ? max(0, (int) $request->query('since_reservation_id')) : null;

        return response()->json(
            $this->buildAdminPayload($admin, $sinceOrderId, $sinceReservationId, includeToken: true)
        );
    }

    /**
     * Send an instant test push notification over ntfy.sh to verify locked-screen delivery on Admin HP.
     */
    public function sendTestPush(AdminPushService $push): JsonResponse
    {
        $sent = $push->broadcastTest();

        return response()->json([
            'ok' => $sent,
            'message' => $sent
                ? 'Sinyal push real-time telah dikirim ke HP pengelola.'
                : 'Gagal menghubungi relay push saat ini.',
        ]);
    }

    /**
     * Stateless token-authenticated polling endpoint for Native Android Admin Background Service.
     */
    public function pollWithToken(Request $request): JsonResponse
    {
        $token = trim((string) ($request->header('X-Admin-Token') ?: $request->query('token', '')));

        if ($token === '' || strlen($token) < 20) {
            return response()->json(['ok' => false, 'message' => 'Token admin tidak valid.'], 401);
        }

        $admin = User::query()
            ->where('is_admin', true)
            ->where('admin_app_token', $token)
            ->first();

        // Fallback deterministik agar HP admin tetap menerima alarm walau Render baru redeploy DB
        if (! $admin) {
            $admin = User::query()
                ->where('is_admin', true)
                ->get()
                ->first(fn (User $candidate): bool => hash_equals(
                    User::deterministicAdminTokenForEmail((string) $candidate->email),
                    $token
                ));

            if ($admin) {
                $admin->ensureAdminAppToken();
            }
        }

        if (! $admin) {
            return response()->json(['ok' => false, 'message' => 'Sesi perangkat admin tidak ditemukan.'], 401);
        }

        $sinceOrderId = $request->query->has('since_order_id') ? max(0, (int) $request->query('since_order_id')) : null;
        $sinceReservationId = $request->query->has('since_reservation_id') ? max(0, (int) $request->query('since_reservation_id')) : null;

        return response()->json(
            $this->buildAdminPayload($admin, $sinceOrderId, $sinceReservationId, includeToken: false)
        );
    }

    /**
     * Live order status polling for logged-in Customer (Web & Customer Android APK).
     */
    public function customerOrdersPoll(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['ok' => false, 'orders' => []], 401);
        }

        $orders = Order::query()
            ->where('user_id', $user->id)
            ->latest('id')
            ->take(5)
            ->get(['id', 'order_number', 'status', 'total_portions', 'total_amount', 'order_type', 'updated_at']);

        return response()->json([
            'ok' => true,
            'server_time' => now()->toIso8601String(),
            'orders' => $orders->map(fn (Order $order): array => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'type_label' => $order->type_label,
                'total_portions' => $order->total_portions,
                'formatted_total' => $order->formatted_total,
                'updated_at' => $order->updated_at?->toIso8601String(),
            ])->values(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildAdminPayload(User $admin, ?int $sinceOrderId, ?int $sinceReservationId, bool $includeToken): array
    {
        $latestOrderId = (int) (Order::query()->max('id') ?? 0);
        $latestReservationId = (int) (Reservation::query()->max('id') ?? 0);

        $newOrdersCount = Order::query()->where('status', Order::STATUS_NEW)->count();
        $todayReservationsCount = Reservation::query()
            ->whereDate('reservation_date', today())
            ->whereIn('status', [Reservation::STATUS_CONFIRMED, Reservation::STATUS_SEATED])
            ->count();

        $freshOrders = $sinceOrderId !== null
            ? Order::query()
                ->with('items')
                ->where('id', '>', $sinceOrderId)
                ->orderBy('id')
                ->take(10)
                ->get()
            : collect();

        $freshReservations = $sinceReservationId !== null
            ? Reservation::query()
                ->with('table')
                ->where('id', '>', $sinceReservationId)
                ->orderBy('id')
                ->take(10)
                ->get()
            : collect();

        $recentOrders = Order::query()
            ->with('items')
            ->latest('id')
            ->take(6)
            ->get();

        $recentReservations = Reservation::query()
            ->with('table')
            ->latest('id')
            ->take(4)
            ->get();

        $payload = [
            'ok' => true,
            'server_time' => now()->toIso8601String(),
            'push_topic' => AdminPushService::topic(),
            'latest_order_id' => $latestOrderId,
            'latest_reservation_id' => $latestReservationId,
            'new_orders_count' => $newOrdersCount,
            'today_reservations_count' => $todayReservationsCount,
            'fresh_orders' => $freshOrders->map(fn (Order $order): array => $this->serializeOrder($order))->values(),
            'fresh_reservations' => $freshReservations->map(fn (Reservation $rsv): array => $this->serializeReservation($rsv))->values(),
            'recent_orders' => $recentOrders->map(fn (Order $order): array => $this->serializeOrder($order))->values(),
            'recent_reservations' => $recentReservations->map(fn (Reservation $rsv): array => $this->serializeReservation($rsv))->values(),
        ];

        if ($includeToken) {
            $payload['device_token'] = $admin->ensureAdminAppToken();
        }

        return $payload;
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeOrder(Order $order): array
    {
        $itemsSummary = $order->items
            ->take(3)
            ->map(fn ($item) => $item->item_name.' x'.$item->quantity)
            ->implode(', ');

        if ($order->items->count() > 3) {
            $itemsSummary .= ' +'.($order->items->count() - 3).' lainnya';
        }

        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'whatsapp_number' => $order->whatsapp_number,
            'order_type' => $order->order_type,
            'type_label' => $order->type_label,
            'pickup_time' => $order->pickup_time,
            'total_portions' => $order->total_portions,
            'total_amount' => $order->total_amount,
            'formatted_total' => $order->formatted_total,
            'status' => $order->status,
            'status_label' => $order->status_label,
            'items_summary' => $itemsSummary,
            'created_at_human' => $order->created_at?->locale('id')->diffForHumans() ?? 'Baru saja',
            'detail_url' => route('admin.orders.show', $order),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeReservation(Reservation $reservation): array
    {
        return [
            'id' => $reservation->id,
            'booking_code' => $reservation->booking_code,
            'customer_name' => $reservation->customer_name,
            'whatsapp_number' => $reservation->whatsapp_number,
            'guest_count' => $reservation->guest_count,
            'table_code' => $reservation->table?->code ?? '-',
            'table_name' => $reservation->table?->name ?? 'Meja',
            'date_label' => $reservation->reservation_date?->locale('id')->translatedFormat('d M Y') ?? '',
            'time_slot' => $reservation->time_slot.' WIB',
            'status' => $reservation->status,
            'status_label' => $reservation->status_label,
            'created_at_human' => $reservation->created_at?->locale('id')->diffForHumans() ?? 'Baru saja',
            'detail_url' => route('admin.reservations.index'),
        ];
    }
}
