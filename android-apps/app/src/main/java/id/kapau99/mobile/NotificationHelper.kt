package id.kapau99.mobile

import android.Manifest
import android.app.Notification
import android.app.NotificationChannel
import android.app.NotificationManager
import android.app.PendingIntent
import android.content.Context
import android.content.Intent
import android.content.pm.PackageManager
import android.media.AudioAttributes
import android.media.AudioManager
import android.media.RingtoneManager
import android.media.ToneGenerator
import android.os.Build
import android.os.VibrationEffect
import android.os.Vibrator
import android.os.VibratorManager
import androidx.core.app.NotificationCompat
import androidx.core.app.NotificationManagerCompat
import androidx.core.content.ContextCompat

object NotificationHelper {
    // Fresh channel ID v2 so Android registers loud HIGH-importance sound & vibration settings cleanly
    const val CHANNEL_ORDERS = "kapau99_orders_loud_v2"
    const val CHANNEL_MONITOR = "kapau99_monitor_status_v2"
    const val EXTRA_TARGET_URL = "target_url"

    private const val PREFS = "kapau99_prefs"
    private const val KEY_DEVICE_TOKEN = "admin_device_token"
    private const val KEY_LAST_ORDER_ID = "last_notified_order_id"
    private const val KEY_LAST_RSV_ID = "last_notified_rsv_id"

    private val VIBRATION_PATTERN = longArrayOf(0L, 320L, 140L, 320L, 140L, 420L)

    fun ensureChannels(context: Context) {
        if (Build.VERSION.SDK_INT < Build.VERSION_CODES.O) return
        val manager = context.getSystemService(Context.NOTIFICATION_SERVICE) as NotificationManager

        val ringtone = RingtoneManager.getDefaultUri(RingtoneManager.TYPE_NOTIFICATION)
        val audioAttrs = AudioAttributes.Builder()
            .setUsage(AudioAttributes.USAGE_NOTIFICATION_RINGTONE)
            .setContentType(AudioAttributes.CONTENT_TYPE_SONIFICATION)
            .build()

        val ordersChannel = NotificationChannel(
            CHANNEL_ORDERS,
            "Pesanan Masuk & Status KAPAU 99",
            NotificationManager.IMPORTANCE_HIGH
        ).apply {
            description = "Notifikasi berbunyi & bergetar setiap ada pesanan baru (pengelola) atau pembaruan status (pelanggan)."
            enableVibration(true)
            vibrationPattern = VIBRATION_PATTERN
            enableLights(true)
            lockscreenVisibility = Notification.VISIBILITY_PUBLIC
            setSound(ringtone, audioAttrs)
        }
        manager.createNotificationChannel(ordersChannel)

        val monitorChannel = NotificationChannel(
            CHANNEL_MONITOR,
            "Pemantau Pesanan Pengelola",
            NotificationManager.IMPORTANCE_LOW
        ).apply {
            description = "Menjaga pemantau pesanan baru tetap aktif di HP pengelola."
            setShowBadge(false)
            setSound(null, null)
            enableVibration(false)
        }
        manager.createNotificationChannel(monitorChannel)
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

    fun clearAdminPollingState(context: Context) {
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
            .edit()
            .remove(KEY_DEVICE_TOKEN)
            .apply()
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
            if (ContextCompat.checkSelfPermission(context, Manifest.permission.POST_NOTIFICATIONS)
                != PackageManager.PERMISSION_GRANTED
            ) {
                return false
            }
        }
        return NotificationManagerCompat.from(context).areNotificationsEnabled()
    }

    /**
     * Explicitly plays the Android notification ringtone + tactile vibration so alerts are NEVER silent
     * even on OEM ROMs (Xiaomi/Oppo/Vivo/Samsung) that mute foreground channel sounds.
     */
    fun playAlertSoundAndVibrate(context: Context) {
        // 1. Tactile vibration burst
        try {
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.S) {
                val vm = context.getSystemService(Context.VIBRATOR_MANAGER_SERVICE) as? VibratorManager
                vm?.defaultVibrator?.vibrate(VibrationEffect.createWaveform(VIBRATION_PATTERN, -1))
            } else {
                @Suppress("DEPRECATION")
                val vibrator = context.getSystemService(Context.VIBRATOR_SERVICE) as? Vibrator
                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.O) {
                    vibrator?.vibrate(VibrationEffect.createWaveform(VIBRATION_PATTERN, -1))
                } else {
                    @Suppress("DEPRECATION")
                    vibrator?.vibrate(VIBRATION_PATTERN, -1)
                }
            }
        } catch (_: Exception) {
            // Ignore hardware without vibrator
        }

        // 2. Audible native notification ringtone (or ToneGenerator fallback)
        try {
            val uri = RingtoneManager.getDefaultUri(RingtoneManager.TYPE_NOTIFICATION)
                ?: RingtoneManager.getDefaultUri(RingtoneManager.TYPE_ALARM)
            val ringtone = if (uri != null) RingtoneManager.getRingtone(context.applicationContext, uri) else null
            if (ringtone != null) {
                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.P) {
                    ringtone.isLooping = false
                }
                ringtone.audioAttributes = AudioAttributes.Builder()
                    .setUsage(AudioAttributes.USAGE_NOTIFICATION_RINGTONE)
                    .setContentType(AudioAttributes.CONTENT_TYPE_SONIFICATION)
                    .build()
                ringtone.play()
                return
            }
        } catch (_: Exception) {
            // Fall through to ToneGenerator
        }

        try {
            val tone = ToneGenerator(AudioManager.STREAM_NOTIFICATION, 100)
            tone.startTone(ToneGenerator.TONE_PROP_BEEP2, 600)
        } catch (_: Exception) {
            // Ignore audio focus error
        }
    }

    fun notifyHighPriority(
        context: Context,
        notificationId: Int,
        title: String,
        body: String,
        targetPathOrUrl: String,
        playDirectAudio: Boolean = true
    ) {
        ensureChannels(context)

        if (playDirectAudio) {
            playAlertSoundAndVibrate(context)
        }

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

        val ringtone = RingtoneManager.getDefaultUri(RingtoneManager.TYPE_NOTIFICATION)

        val notif = NotificationCompat.Builder(context, CHANNEL_ORDERS)
            .setSmallIcon(R.drawable.ic_notif_bell)
            .setContentTitle(title)
            .setContentText(body)
            .setStyle(NotificationCompat.BigTextStyle().bigText(body))
            .setPriority(NotificationCompat.PRIORITY_MAX)
            .setCategory(NotificationCompat.CATEGORY_MESSAGE)
            .setVisibility(NotificationCompat.VISIBILITY_PUBLIC)
            .setSound(ringtone)
            .setVibrate(VIBRATION_PATTERN)
            .setAutoCancel(true)
            .setOnlyAlertOnce(false)
            .setContentIntent(pendingIntent)
            .build()

        try {
            NotificationManagerCompat.from(context).notify(notificationId, notif)
        } catch (_: SecurityException) {
            // Ignored when permission revoked mid-session
        }
    }
}
