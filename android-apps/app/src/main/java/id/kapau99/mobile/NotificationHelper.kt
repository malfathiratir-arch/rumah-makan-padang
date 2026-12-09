package id.kapau99.mobile

import android.Manifest
import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.PendingIntent
import android.content.Context
import android.content.Intent
import android.content.pm.PackageManager
import android.media.AudioAttributes
import android.media.RingtoneManager
import android.os.Build
import androidx.core.app.NotificationCompat
import androidx.core.app.NotificationManagerCompat
import androidx.core.content.ContextCompat

object NotificationHelper {
    const val CHANNEL_ORDERS = "kapau99_orders_alert_v1"
    const val CHANNEL_MONITOR = "kapau99_monitor_status_v1"
    const val EXTRA_TARGET_URL = "target_url"

    private const val PREFS = "kapau99_prefs"
    private const val KEY_DEVICE_TOKEN = "admin_device_token"
    private const val KEY_LAST_ORDER_ID = "last_notified_order_id"
    private const val KEY_LAST_RSV_ID = "last_notified_rsv_id"

    fun ensureChannels(context: Context) {
        if (Build.VERSION.SDK_INT < Build.VERSION_CODES.O) return
        val manager = context.getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

        val ringtone = RingtoneManager.getDefaultUri(RingtoneManager.TYPE_NOTIFICATION)
        val audioAttrs = AudioAttributes.Builder()
            .setUsage(AudioAttributes.USAGE_NOTIFICATION)
            .setContentType(AudioAttributes.CONTENT_TYPE_SONIFICATION)
            .build()

        val ordersChannel = NotificationChannel(
            CHANNEL_ORDERS,
            if (BuildConfig.IS_ADMIN_APP) "Pesanan & Reservasi Masuk" else "Status Pesanan KAPAU 99",
            NotificationManager.IMPORTANCE_HIGH
        ).apply {
            description = if (BuildConfig.IS_ADMIN_APP) {
                "Notifikasi langsung berbunyi & bergetar setiap ada pesanan atau reservasi pelanggan baru."
            } else {
                "Pemberitahuan otomatis saat dapur memproses atau menyiapkan pesanan Anda."
            }
            enableVibration(true)
            vibrationPattern = longArrayOf(0L, 280L, 120L, 280L)
            enableLights(true)
            setSound(ringtone, audioAttrs)
        }
        manager.createNotificationChannel(ordersChannel)

        if (BuildConfig.IS_ADMIN_APP) {
            val monitorChannel = NotificationChannel(
                CHANNEL_MONITOR,
                "Pemantau Latar Pesanan",
                NotificationManager.IMPORTANCE_MIN
            ).apply {
                description = "Menjaga pemantau pesanan baru KAPAU 99 tetap aktif di latar belakang."
                setShowBadge(false)
            }
            manager.createNotificationChannel(monitorChannel)
        }
    }

    fun saveAdminPollingState(context: Context, token: String, latestOrderId: Long, latestRsvId: Long) {
        val prefs = context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
        val editor = prefs.edit().putString(KEY_DEVICE_TOKEN, token)
        if (!prefs.contains(KEY_LAST_ORDER_ID)) {
            editor.putLong(KEY_LAST_ORDER_ID, latestOrderId.coerceAtLeast(0L))
        }
        if (!prefs.contains(KEY_LAST_RSV_ID)) {
            editor.putLong(KEY_LAST_RSV_ID, latestRsvId.coerceAtLeast(0L))
        }
        editor.apply()
    }

    fun getAdminToken(context: Context): String? =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getString(KEY_DEVICE_TOKEN, null)

    fun getLastOrderId(context: Context): Long =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getLong(KEY_LAST_ORDER_ID, -1L)

    fun setLastOrderId(context: Context, id: Long) {
        val prefs = context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
        if (id > prefs.getLong(KEY_LAST_ORDER_ID, -1L)) {
            prefs.edit().putLong(KEY_LAST_ORDER_ID, id).apply()
        }
    }

    fun getLastReservationId(context: Context): Long =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getLong(KEY_LAST_RSV_ID, -1L)

    fun setLastReservationId(context: Context, id: Long) {
        val prefs = context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
        if (id > prefs.getLong(KEY_LAST_RSV_ID, -1L)) {
            prefs.edit().putLong(KEY_LAST_RSV_ID, id).apply()
        }
    }

    fun canPostNotifications(context: Context): Boolean {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
            return ContextCompat.checkSelfPermission(
                context,
                Manifest.permission.POST_NOTIFICATIONS
            ) == PackageManager.PERMISSION_GRANTED
        }
        return NotificationManagerCompat.from(context).areNotificationsEnabled()
    }

    fun notifyHighPriority(
        context: Context,
        notificationId: Int,
        title: String,
        body: String,
        targetPathOrUrl: String
    ) {
        ensureChannels(context)
        if (!canPostNotifications(context)) return

        val fullUrl = if (targetPathOrUrl.startsWith("http")) {
            targetPathOrUrl
        } else {
            BuildConfig.BASE_URL.trimEnd('/') + "/" + targetPathOrUrl.trimStart('/')
        }

        val intent = Intent(context, MainActivity::class.java).apply {
            flags = Intent.FLAG_ACTIVITY_SINGLE_TOP or Intent.FLAG_ACTIVITY_CLEAR_TOP
            putExtra(EXTRA_TARGET_URL, fullUrl)
        }

        val pendingIntent = PendingIntent.getActivity(
            context,
            notificationId,
            intent,
            PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
        )

        val notif = NotificationCompat.Builder(context, CHANNEL_ORDERS)
            .setSmallIcon(R.drawable.ic_notif_bell)
            .setContentTitle(title)
            .setContentText(body)
            .setStyle(NotificationCompat.BigTextStyle().bigText(body))
            .setPriority(NotificationCompat.PRIORITY_HIGH)
            .setCategory(NotificationCompat.CATEGORY_MESSAGE)
            .setAutoCancel(true)
            .setDefaults(NotificationCompat.DEFAULT_ALL)
            .setContentIntent(pendingIntent)
            .build()

        try {
            NotificationManagerCompat.from(context).notify(notificationId, notif)
        } catch (_: SecurityException) {
            // Ignored when permission revoked mid-session
        }
    }
}
