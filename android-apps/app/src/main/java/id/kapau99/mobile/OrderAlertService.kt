package id.kapau99.mobile

import android.app.PendingIntent
import android.app.Service
import android.content.Context
import android.content.Intent
import android.content.pm.ServiceInfo
import android.net.ConnectivityManager
import android.net.Network
import android.os.Build
import android.os.IBinder
import androidx.core.app.NotificationCompat
import androidx.core.app.NotificationManagerCompat
import androidx.core.app.ServiceCompat
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale
import java.util.concurrent.Executors
import java.util.concurrent.ScheduledExecutorService
import java.util.concurrent.TimeUnit

class OrderAlertService : Service() {

    private var scheduler: ScheduledExecutorService? = null
    private var pushStream: NtfyStreamListener? = null
    private var networkCallback: ConnectivityManager.NetworkCallback? = null

    override fun onCreate() {
        super.onCreate()
        isRunning = true
        NotificationHelper.ensureChannels(this)
        startForegroundSafe()
        startPushStream()
        startPollingLoop()
        registerNetworkWatcher()
        OrderPollReceiver.scheduleNext(applicationContext, 15_000L)
    }

    override fun onStartCommand(intent: Intent?, flags: Int, startId: Int): Int {
        if (NotificationHelper.getAdminToken(this).isNullOrEmpty()) {
            stopSelf()
            return START_NOT_STICKY
        }
        isRunning = true
        startForegroundSafe()
        startPushStream()
        startPollingLoop()
        OrderPollReceiver.scheduleNext(applicationContext, 15_000L)
        return START_STICKY
    }

    override fun onTaskRemoved(rootIntent: Intent?) {
        if (!NotificationHelper.getAdminToken(applicationContext).isNullOrEmpty()) {
            OrderPollReceiver.scheduleNext(applicationContext, 6_000L)
        }
        super.onTaskRemoved(rootIntent)
    }

    override fun onTimeout(startId: Int, fgsType: Int) {
        if (!NotificationHelper.getAdminToken(applicationContext).isNullOrEmpty()) {
            OrderPollReceiver.scheduleNext(applicationContext, 10_000L)
        }
        stopSelf()
    }

    override fun onDestroy() {
        isRunning = false
        unregisterNetworkWatcher()
        pushStream?.stop()
        pushStream = null
        scheduler?.shutdownNow()
        scheduler = null
        if (!NotificationHelper.getAdminToken(applicationContext).isNullOrEmpty()) {
            OrderPollReceiver.scheduleNext(applicationContext, 10_000L)
        }
        super.onDestroy()
    }

    override fun onBind(intent: Intent?): IBinder? = null

    private fun buildMonitorNotification(statusLine: String): android.app.Notification {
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

        return NotificationCompat.Builder(this, NotificationHelper.CHANNEL_MONITOR)
            .setSmallIcon(R.drawable.ic_notif_bell)
            .setContentTitle("KAPAU 99 — Alarm Pesanan Aktif")
            .setContentText(statusLine)
            .setOngoing(true)
            .setSilent(true)
            .setOnlyAlertOnce(true)
            .setPriority(NotificationCompat.PRIORITY_LOW)
            .setContentIntent(pendingIntent)
            .build()
    }

    private fun startForegroundSafe() {
        val notification = buildMonitorNotification("Menghubungkan push pesanan real-time...")
        val fgsType = if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
            ServiceInfo.FOREGROUND_SERVICE_TYPE_DATA_SYNC
        } else {
            0
        }

        try {
            ServiceCompat.startForeground(this, FOREGROUND_NOTIF_ID, notification, fgsType)
        } catch (e: Exception) {
            NotificationHelper.recordPollError(applicationContext, "FGS: ${e.javaClass.simpleName}")
            stopSelf()
        }
    }

    private fun startPushStream() {
        if (pushStream != null) return
        pushStream = NtfyStreamListener(applicationContext) { connected ->
            updateMonitorStatus(connected)
        }.also { it.start() }
    }

    private fun startPollingLoop() {
        if (scheduler != null) return
        scheduler = Executors.newSingleThreadScheduledExecutor()
        scheduler?.scheduleWithFixedDelay(
            {
                val ok = OrderPoller.pollOnce(applicationContext)
                if (ok) {
                    updateMonitorStatus(NtfyStreamListener.isConnected)
                }
            },
            2L,
            POLL_INTERVAL_SECONDS,
            TimeUnit.SECONDS
        )
    }

    private fun registerNetworkWatcher() {
        if (networkCallback != null) return
        val cm = getSystemService(Context.CONNECTIVITY_SERVICE) as? ConnectivityManager ?: return
        val cb = object : ConnectivityManager.NetworkCallback() {
            override fun onAvailable(network: Network) {
                pushStream?.forceReconnect()
            }
        }
        try {
            cm.registerDefaultNetworkCallback(cb)
            networkCallback = cb
        } catch (_: Exception) {
            // Ignore
        }
    }

    private fun unregisterNetworkWatcher() {
        val cb = networkCallback ?: return
        networkCallback = null
        try {
            val cm = getSystemService(Context.CONNECTIVITY_SERVICE) as? ConnectivityManager
            cm?.unregisterNetworkCallback(cb)
        } catch (_: Exception) {
            // Ignore
        }
    }

    private fun updateMonitorStatus(pushConnected: Boolean) {
        if (!NotificationHelper.canPostNotifications(this)) return
        try {
            val timeStr = SimpleDateFormat("HH:mm:ss", Locale("id", "ID")).format(Date())
            val line = if (pushConnected) {
                "Push Real-Time Terhubung · Cek $timeStr"
            } else {
                "Terakhir cek $timeStr · Siap menerima pesanan"
            }
            NotificationManagerCompat.from(this).notify(
                FOREGROUND_NOTIF_ID,
                buildMonitorNotification(line)
            )
        } catch (_: Exception) {
            // Ignore
        }
    }

    companion object {
        private const val FOREGROUND_NOTIF_ID = 9901
        private const val POLL_INTERVAL_SECONDS = 12L

        @Volatile
        var isRunning: Boolean = false
            private set

        fun ensureRunningIfAdmin(context: Context) {
            val appCtx = context.applicationContext
            if (NotificationHelper.getAdminToken(appCtx).isNullOrEmpty()) return

            OrderPollReceiver.scheduleNext(appCtx, 15_000L)

            val intent = Intent(appCtx, OrderAlertService::class.java)
            try {
                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
                    appCtx.startForegroundService(intent)
                } else {
                    appCtx.startService(intent)
                }
            } catch (e: Exception) {
                NotificationHelper.recordPollError(appCtx, "StartFGS: ${e.javaClass.simpleName}")
            }
        }

        fun stop(context: Context) {
            val appCtx = context.applicationContext
            isRunning = false
            OrderPollReceiver.cancel(appCtx)
            try {
                appCtx.stopService(Intent(appCtx, OrderAlertService::class.java))
            } catch (_: Exception) {
                // Ignore
            }
        }
    }
}
