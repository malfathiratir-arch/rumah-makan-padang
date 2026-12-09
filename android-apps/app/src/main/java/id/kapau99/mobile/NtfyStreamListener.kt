package id.kapau99.mobile

import android.content.Context
import android.os.PowerManager
import org.json.JSONObject
import java.io.BufferedReader
import java.io.InputStreamReader
import java.net.HttpURLConnection
import java.net.URL
import java.util.concurrent.atomic.AtomicBoolean

/**
 * Persistent HTTPS NDJSON push listener connected to ntfy.sh/<secret_topic>/json.
 * Cellular/Wi-Fi modem hardware interrupts wake Android in < 1 second even when the screen is off.
 */
class NtfyStreamListener(
    private val context: Context,
    private val onStatusChanged: (connected: Boolean) -> Unit
) {
    private val running = AtomicBoolean(false)
    @Volatile
    private var workerThread: Thread? = null
    @Volatile
    private var activeConnection: HttpURLConnection? = null

    fun start() {
        if (!running.compareAndSet(false, true)) return
        workerThread = Thread({ runLoop() }, "Kapau99PushStream").apply {
            isDaemon = true
            start()
        }
    }

    fun stop() {
        running.set(false)
        isConnected = false
        try {
            activeConnection?.disconnect()
        } catch (_: Exception) {
            // Ignore
        }
        workerThread?.interrupt()
        workerThread = null
    }

    fun forceReconnect() {
        try {
            activeConnection?.disconnect()
        } catch (_: Exception) {
            // Ignore
        }
    }

    private fun runLoop() {
        var backoffMs = 2_000L
        val appCtx = context.applicationContext

        while (running.get()) {
            val token = NotificationHelper.getAdminToken(appCtx)
            if (token.isNullOrEmpty()) {
                isConnected = false
                onStatusChanged(false)
                break
            }

            var topic = NotificationHelper.getPushTopic(appCtx)
            if (topic.isNullOrBlank()) {
                // Fetch topic from server via normal poll first
                OrderPoller.pollOnce(appCtx)
                topic = NotificationHelper.getPushTopic(appCtx)
            }

            if (topic.isNullOrBlank()) {
                sleepQuietly(4_000L)
                continue
            }

            var conn: HttpURLConnection? = null
            try {
                val url = URL("https://ntfy.sh/$topic/json")
                conn = (url.openConnection() as HttpURLConnection).apply {
                    requestMethod = "GET"
                    connectTimeout = 15_000
                    readTimeout = 95_000 // ntfy.sh sends keepalive roughly every 45s
                    useCaches = false
                    setRequestProperty("Accept", "application/x-ndjson")
                }
                activeConnection = conn

                if (conn.responseCode == HttpURLConnection.HTTP_OK) {
                    backoffMs = 2_000L
                    BufferedReader(InputStreamReader(conn.inputStream, Charsets.UTF_8)).use { reader ->
                        while (running.get()) {
                            val line = reader.readLine() ?: break
                            if (line.isBlank()) continue
                            handleLine(appCtx, line)
                        }
                    }
                }
            } catch (_: Exception) {
                // Network switch / timeout -> reconnect below
            } finally {
                isConnected = false
                onStatusChanged(false)
                try {
                    conn?.disconnect()
                } catch (_: Exception) {
                    // Ignore
                }
                activeConnection = null
            }

            if (!running.get()) break

            // Catch up any order missed during brief disconnect before reconnecting stream
            OrderPoller.pollOnce(appCtx)
            sleepQuietly(backoffMs)
            backoffMs = (backoffMs * 2L).coerceAtMost(20_000L)
        }
    }

    private fun handleLine(appCtx: Context, rawLine: String) {
        try {
            val outer = JSONObject(rawLine)
            when (outer.optString("event")) {
                "open" -> {
                    isConnected = true
                    NotificationHelper.recordPollSuccess(appCtx)
                    onStatusChanged(true)
                }
                "keepalive" -> {
                    isConnected = true
                    NotificationHelper.recordPollSuccess(appCtx)
                    onStatusChanged(true)
                }
                "message" -> {
                    val pm = appCtx.getSystemService(Context.POWER_SERVICE) as? PowerManager
                    val wl = try {
                        pm?.newWakeLock(PowerManager.PARTIAL_WAKE_LOCK, "kapau99:push_msg")?.apply {
                            setReferenceCounted(false)
                            acquire(10_000L)
                        }
                    } catch (_: Exception) {
                        null
                    }

                    try {
                        val msgText = outer.optString("message", "")
                        if (msgText.isBlank()) return
                        val payload = JSONObject(msgText)
                        val type = payload.optString("type", "")
                        val id = payload.optLong("id", 0L)
                        val title = payload.optString("title", "Pesanan Baru KAPAU 99")
                        val body = payload.optString("body", "Ada pesanan baru masuk.")
                        val url = payload.optString("url", "/admin/orders")

                        NotificationHelper.recordPollSuccess(appCtx)

                        when (type) {
                            "order" -> {
                                if (id > 0L && id <= NotificationHelper.getLastOrderId(appCtx)) return
                                if (id > 0L) NotificationHelper.setLastOrderId(appCtx, id)
                                NotificationHelper.notifyHighPriority(
                                    context = appCtx,
                                    notificationId = 20000 + ((if (id > 0L) id else System.currentTimeMillis()) % 10000).toInt(),
                                    title = title,
                                    body = body,
                                    targetPathOrUrl = url,
                                    playDirectAudio = true
                                )
                            }
                            "reservation" -> {
                                if (id > 0L && id <= NotificationHelper.getLastReservationId(appCtx)) return
                                if (id > 0L) NotificationHelper.setLastReservationId(appCtx, id)
                                NotificationHelper.notifyHighPriority(
                                    context = appCtx,
                                    notificationId = 30000 + ((if (id > 0L) id else System.currentTimeMillis()) % 10000).toInt(),
                                    title = title,
                                    body = body,
                                    targetPathOrUrl = url,
                                    playDirectAudio = true
                                )
                            }
                            "test" -> {
                                NotificationHelper.notifyHighPriority(
                                    context = appCtx,
                                    notificationId = 50000 + (System.currentTimeMillis() % 10000).toInt(),
                                    title = title,
                                    body = body,
                                    targetPathOrUrl = url,
                                    playDirectAudio = true
                                )
                            }
                        }
                    } finally {
                        try {
                            if (wl?.isHeld == true) wl.release()
                        } catch (_: Exception) {
                            // Ignore
                        }
                    }
                }
            }
        } catch (_: Exception) {
            // Ignore malformed line
        }
    }

    private fun sleepQuietly(ms: Long) {
        try {
            Thread.sleep(ms)
        } catch (_: InterruptedException) {
            // Interrupted on stop
        }
    }

    companion object {
        @Volatile
        var isConnected: Boolean = false
            private set
    }
}
