package id.kapau99.mobile

import android.content.Context
import android.os.PowerManager
import org.json.JSONObject
import java.net.HttpURLConnection
import java.net.URL
import java.net.URLEncoder

/**
 * Thread-safe, WakeLock-protected polling client shared by OrderAlertService (fast 5s loop)
 * and OrderPollReceiver (Doze-proof hardware RTC AlarmManager heartbeat).
 */
object OrderPoller {
    private val lock = Any()

    fun pollOnce(context: Context): Boolean = synchronized(lock) {
        val appCtx = context.applicationContext
        val token = NotificationHelper.getAdminToken(appCtx)?.trim()
        if (token.isNullOrEmpty()) return false

        val pm = appCtx.getSystemService(Context.POWER_SERVICE) as? PowerManager
        val wakeLock = try {
            pm?.newWakeLock(PowerManager.PARTIAL_WAKE_LOCK, "kapau99:poll_wakelock")?.apply {
                setReferenceCounted(false)
                acquire(15_000L)
            }
        } catch (_: Exception) {
            null
        }

        var conn: HttpURLConnection? = null
        try {
            val lastOrderId = NotificationHelper.getLastOrderId(appCtx)
            val lastRsvId = NotificationHelper.getLastReservationId(appCtx)

            val encodedToken = URLEncoder.encode(token, "UTF-8")
            val queryParts = mutableListOf("token=$encodedToken")
            if (lastOrderId >= 0L) queryParts.add("since_order_id=$lastOrderId")
            if (lastRsvId >= 0L) queryParts.add("since_reservation_id=$lastRsvId")
            val endpoint = "${BuildConfig.BASE_URL}/api/admin-alerts/poll?" + queryParts.joinToString("&")

            conn = (URL(endpoint).openConnection() as HttpURLConnection).apply {
                requestMethod = "GET"
                connectTimeout = 10_000
                readTimeout = 12_000
                useCaches = false
                setRequestProperty("Accept", "application/json")
                setRequestProperty("Cache-Control", "no-cache")
                setRequestProperty("X-Admin-Token", token)
            }

            val status = conn.responseCode
            if (status == HttpURLConnection.HTTP_UNAUTHORIZED) {
                NotificationHelper.recordPollError(appCtx, "Token tidak sah (401)")
                NotificationHelper.clearAdminPollingState(appCtx)
                OrderPollReceiver.cancel(appCtx)
                OrderAlertService.stop(appCtx)
                return false
            }

            if (status != HttpURLConnection.HTTP_OK) {
                NotificationHelper.recordPollError(appCtx, "HTTP $status")
                return false
            }

            val body = conn.inputStream.bufferedReader().use { it.readText() }
            val json = JSONObject(body)
            if (!json.optBoolean("ok", false)) return false

            NotificationHelper.recordPollSuccess(appCtx)

            val pushTopic = json.optString("push_topic", "")
            if (pushTopic.isNotBlank()) {
                NotificationHelper.setPushTopic(appCtx, pushTopic)
            }

            val latestOrderId = json.optLong("latest_order_id", 0L)
            val latestRsvId = json.optLong("latest_reservation_id", 0L)

            // Auto-recover baseline if Render DB was freshly reseeded with lower IDs
            if (lastOrderId > latestOrderId) {
                NotificationHelper.setLastOrderId(appCtx, latestOrderId, force = true)
            }
            if (lastRsvId > latestRsvId) {
                NotificationHelper.setLastReservationId(appCtx, latestRsvId, force = true)
            }

            if (lastOrderId >= 0L) {
                val freshOrders = json.optJSONArray("fresh_orders")
                if (freshOrders != null) {
                    for (i in 0 until freshOrders.length()) {
                        val ord = freshOrders.optJSONObject(i) ?: continue
                        val ordId = ord.optLong("id", 0L)
                        if (ordId <= NotificationHelper.getLastOrderId(appCtx)) continue

                        val number = ord.optString("order_number", "Pesanan Baru")
                        val customer = ord.optString("customer_name", "Pelanggan")
                        val portions = ord.optInt("total_portions", 1)
                        val total = ord.optString("formatted_total", "")
                        val typeLabel = ord.optString("type_label", "")
                        val detailUrl = ord.optString("detail_url", "/admin/orders")

                        NotificationHelper.setLastOrderId(appCtx, ordId)
                        NotificationHelper.notifyHighPriority(
                            context = appCtx,
                            notificationId = 20000 + (ordId % 10000).toInt(),
                            title = "Pesanan Baru $number",
                            body = "$customer · $portions porsi ($total) — $typeLabel",
                            targetPathOrUrl = detailUrl,
                            playDirectAudio = true
                        )
                    }
                }
            } else {
                NotificationHelper.setLastOrderId(appCtx, latestOrderId, force = true)
            }

            if (lastRsvId >= 0L) {
                val freshRsv = json.optJSONArray("fresh_reservations")
                if (freshRsv != null) {
                    for (i in 0 until freshRsv.length()) {
                        val rsv = freshRsv.optJSONObject(i) ?: continue
                        val rsvId = rsv.optLong("id", 0L)
                        if (rsvId <= NotificationHelper.getLastReservationId(appCtx)) continue

                        val code = rsv.optString("booking_code", "Reservasi")
                        val customer = rsv.optString("customer_name", "Tamu")
                        val guests = rsv.optInt("guest_count", 2)
                        val tableCode = rsv.optString("table_code", "-")
                        val slot = rsv.optString("time_slot", "")
                        val detailUrl = rsv.optString("detail_url", "/admin/reservations")

                        NotificationHelper.setLastReservationId(appCtx, rsvId)
                        NotificationHelper.notifyHighPriority(
                            context = appCtx,
                            notificationId = 30000 + (rsvId % 10000).toInt(),
                            title = "Reservasi Baru $code",
                            body = "$customer ($guests tamu) · $tableCode · $slot",
                            targetPathOrUrl = detailUrl,
                            playDirectAudio = true
                        )
                    }
                }
            } else {
                NotificationHelper.setLastReservationId(appCtx, latestRsvId, force = true)
            }

            if (latestOrderId > NotificationHelper.getLastOrderId(appCtx)) {
                NotificationHelper.setLastOrderId(appCtx, latestOrderId)
            }
            if (latestRsvId > NotificationHelper.getLastReservationId(appCtx)) {
                NotificationHelper.setLastReservationId(appCtx, latestRsvId)
            }
            return true
        } catch (e: Exception) {
            NotificationHelper.recordPollError(appCtx, e.javaClass.simpleName)
            return false
        } finally {
            conn?.disconnect()
            try {
                if (wakeLock?.isHeld == true) wakeLock.release()
            } catch (_: Exception) {
                // Ignore
            }
        }
    }
}
