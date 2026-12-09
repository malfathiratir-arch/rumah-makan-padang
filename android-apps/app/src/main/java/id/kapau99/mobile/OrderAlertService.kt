package id.kapau99.mobile

import android.app.PendingIntent
import android.app.Service
import android.content.Context
import android.content.Intent
import android.content.pm.ServiceInfo
import android.os.Build
import android.os.IBinder
import androidx.core.app.NotificationCompat
import androidx.core.app.ServiceCompat
import org.json.JSONObject
import java.net.HttpURLConnection
import java.net.URL
import java.net.URLEncoder
import java.util.concurrent.Executors
import java.util.concurrent.ScheduledExecutorService
import java.util.concurrent.TimeUnit

class OrderAlertService : Service() {

    private var scheduler: ScheduledExecutorService? = null

    override fun onCreate() {
        super.onCreate()
        NotificationHelper.ensureChannels(this)
        startForegroundSafe()
        startPollingLoop()
    }

    override fun onStartCommand(intent: Intent?, flags: Int, startId: Int): Int {
        if (NotificationHelper.getAdminToken(this).isNullOrEmpty()) {
            stopSelf()
            return START_NOT_STICKY
        }
        startForegroundSafe()
        return START_STICKY
    }

    override fun onTimeout(startId: Int, fgsType: Int) {
        stopSelf()
    }

    override fun onDestroy() {
        scheduler?.shutdownNow()
        scheduler = null
        super.onDestroy()
    }

    override fun onBind(intent: Intent?): IBinder? = null

    private fun startForegroundSafe() {
        val openIntent = Intent(this, MainActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_SINGLE_TOP or Intent.FLAG_ACTIVITY_CLEAR_TOP
            putExtra(NotificationHelper.EXTRA_TARGET_URL, BuildConfig.BASE_URL + "/admin/orders")
        }

        val pendingIntent = PendingIntent.getActivity(
            this,
            FOREGROUND_NOTIF_ID,
            openIntent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )

        val notification = NotificationCompat.Builder(this, NotificationHelper.CHANNEL_MONITOR)
            .setSmallIcon(R.drawable.ic_notif_bell)
            .setContentTitle("KAPAU 99 — Mode Pengelola Aktif")
            .setContentText("Memantau pesanan & reservasi masuk secara langsung")
            .setOngoing(true)
            .setSilent(true)
            .setPriority(NotificationCompat.PRIORITY_MIN)
            .setContentIntent(pendingIntent)
            .build()

        val fgsType = if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
            ServiceInfo.FOREGROUND_SERVICE_TYPE_DATA_SYNC
        } else {
            0
        }

        try {
            ServiceCompat.startForeground(this, FOREGROUND_NOTIF_ID, notification, fgsType)
        } catch (_: Exception) {
            stopSelf()
        }
    }

    private fun startPollingLoop() {
        if (scheduler != null) return
        scheduler = Executors.newSingleThreadScheduledExecutor()
        scheduler?.scheduleWithFixedDelay(
            { pollServerOnce() },
            5L,
            POLL_INTERVAL_SECONDS,
            TimeUnit.SECONDS
        )
    }

    private fun pollServerOnce() {
        val token = NotificationHelper.getAdminToken(this)?.trim()
        if (token.isNullOrEmpty()) {
            stopSelf()
            return
        }

        val lastOrderId = NotificationHelper.getLastOrderId(this)
        val lastRsvId = NotificationHelper.getLastReservationId(this)

        var conn: HttpURLConnection? = null
        try {
            val encodedToken = URLEncoder.encode(token, "UTF-8")
            val queryParts = mutableListOf("token=$encodedToken")
            if (lastOrderId >= 0L) queryParts.add("since_order_id=$lastOrderId")
            if (lastRsvId >= 0L) queryParts.add("since_reservation_id=$lastRsvId")
            val endpoint = "${BuildConfig.BASE_URL}/api/admin-alerts/poll?" + queryParts.joinToString("&")

            conn = (URL(endpoint).openConnection() as HttpURLConnection).apply {
                requestMethod = "GET"
                connectTimeout = 10000
                readTimeout = 12000
                setRequestProperty("Accept", "application/json")
                setRequestProperty("X-Admin-Token", token)
            }

            if (conn.responseCode == HttpURLConnection.HTTP_UNAUTHORIZED) {
                NotificationHelper.clearAdminPollingState(this)
                stopSelf()
                return
            }

            if (conn.responseCode != HttpURLConnection.HTTP_OK) return

            val body = conn.inputStream.bufferedReader().use { it.readText() }
            val json = JSONObject(body)
            if (!json.optBoolean("ok", false)) return

            val latestOrderId = json.optLong("latest_order_id", lastOrderId)
            val latestRsvId = json.optLong("latest_reservation_id", lastRsvId)

            if (lastOrderId >= 0L) {
                val freshOrders = json.optJSONArray("fresh_orders")
                if (freshOrders != null) {
                    for (i in 0 until freshOrders.length()) {
                        val ord = freshOrders.optJSONObject(i) ?: continue
                        val ordId = ord.optLong("id", 0L)
                        if (ordId <= NotificationHelper.getLastOrderId(this)) continue

                        val number = ord.optString("order_number", "Pesanan Baru")
                        val customer = ord.optString("customer_name", "Pelanggan")
                        val portions = ord.optInt("total_portions", 1)
                        val total = ord.optString("formatted_total", "")
                        val typeLabel = ord.optString("type_label", "")
                        val detailUrl = ord.optString("detail_url", "/admin/orders")

                        NotificationHelper.setLastOrderId(this, ordId)
                        NotificationHelper.notifyHighPriority(
                            context = this,
                            notificationId = 20000 + (ordId % 10000).toInt(),
                            title = "Pesanan Baru $number",
                            body = "$customer · $portions porsi ($total) — $typeLabel",
                            targetPathOrUrl = detailUrl
                        )
                    }
                }
            }

            if (lastRsvId >= 0L) {
                val freshRsv = json.optJSONArray("fresh_reservations")
                if (freshRsv != null) {
                    for (i in 0 until freshRsv.length()) {
                        val rsv = freshRsv.optJSONObject(i) ?: continue
                        val rsvId = rsv.optLong("id", 0L)
                        if (rsvId <= NotificationHelper.getLastReservationId(this)) continue

                        val code = rsv.optString("booking_code", "Reservasi")
                        val customer = rsv.optString("customer_name", "Tamu")
                        val guests = rsv.optInt("guest_count", 2)
                        val tableCode = rsv.optString("table_code", "-")
                        val slot = rsv.optString("time_slot", "")
                        val detailUrl = rsv.optString("detail_url", "/admin/reservations")

                        NotificationHelper.setLastReservationId(this, rsvId)
                        NotificationHelper.notifyHighPriority(
                            context = this,
                            notificationId = 30000 + (rsvId % 10000).toInt(),
                            title = "Reservasi Baru $code",
                            body = "$customer ($guests tamu) · $tableCode · $slot",
                            targetPathOrUrl = detailUrl
                        )
                    }
                }
            }

            if (latestOrderId > NotificationHelper.getLastOrderId(this)) {
                NotificationHelper.setLastOrderId(this, latestOrderId)
            }
            if (latestRsvId > NotificationHelper.getLastReservationId(this)) {
                NotificationHelper.setLastReservationId(this, latestRsvId)
            }
        } catch (_: Exception) {
            // Silent retry on next scheduled interval
        } finally {
            conn?.disconnect()
        }
    }

    companion object {
        private const val FOREGROUND_NOTIF_ID = 9901
        private const val POLL_INTERVAL_SECONDS = 12L

        fun ensureRunningIfAdmin(context: Context) {
            if (NotificationHelper.getAdminToken(context).isNullOrEmpty()) return

            val intent = Intent(context, OrderAlertService::class.java)
            try {
                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
                    context.startForegroundService(intent)
                } else {
                    context.startService(intent)
                }
            } catch (_: Exception) {
                // Gracefully ignored if background launch restricted by OEM
            }
        }

        fun stop(context: Context) {
            try {
                context.stopService(Intent(context, OrderAlertService::class.java))
            } catch (_: Exception) {
                // Ignore
            }
        }
    }
}
