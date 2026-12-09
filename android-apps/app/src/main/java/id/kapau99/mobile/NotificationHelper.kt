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
import android.os.PowerManager
import android.os.VibrationEffect
import android.os.Vibrator
import android.os.VibratorManager
import androidx.core.app.NotificationCompat
import androidx.core.app.NotificationManagerCompat
import androidx.core.content.ContextCompat

object NotificationHelper {
    // Channel v3: HIGH importance + loud ringtone + public lockscreen + vibration
    const val CHANNEL_ORDERS = "kapau99_orders_alarm_v3"
    const val CHANNEL_MONITOR = "kapau99_monitor_status_v3"
    const val EXTRA_TARGET_URL = "target_url"

    private const val PREFS = "kapau99_prefs"
    private const val KEY_DEVICE_TOKEN = "admin_device_token"
    private const val KEY_PUSH_TOPIC = "admin_push_topic"
    private const val KEY_LAST_ORDER_ID = "last_notified_order_id"
    private const val KEY_LAST_RSV_ID = "last_notified_rsv_id"
    private const val KEY_LAST_POLL_OK_MS = "last_poll_ok_ms"
    private const val KEY_LAST_POLL_ERROR = "last_poll_error"

    private val VIBRATION_PATTERN = longArrayOf(0L, 400L, 150L, 400L, 150L, 500L)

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
            "Alarm Pesanan Masuk KAPAU 99",
            NotificationManager.IMPORTANCE_HIGH
        ).apply {
            description = "Notifikasi berbunyi keras & bergetar setiap ada pesanan baru atau pembaruan status."
            enableVibration(true)
            vibrationPattern = VIBRATION_PATTERN
            enableLights(true)
            lockscreenVisibility = Notification.VISIBILITY_PUBLIC
            setSound(ringtone, audioAttrs)
        }
        manager.createNotificationChannel(ordersChannel)

        val monitorChannel = NotificationChannel(
            CHANNEL_MONITOR,
            "Pemantau Latar Pesanan (Admin)",
            NotificationManager.IMPORTANCE_LOW
        ).apply {
            description = "Menjaga pemantau pesanan baru KAPAU 99 tetap aktif walau aplikasi ditutup."
            setShowBadge(false)
            setSound(null, null)
            enableVibration(false)
        }
        manager.createNotificationChannel(monitorChannel)
    }

    fun saveAdminPollingState(context: Context, token: String, latestOrderId: Long, latestRsvId: Long) {
        val prefs = context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
        val editor = prefs.edit().putString(KEY_DEVICE_TOKEN, token)
        val prevOrder = prefs.getLong(KEY_LAST_ORDER_ID, -1L)
        val prevRsv = prefs.getLong(KEY_LAST_RSV_ID, -1L)

        // Set baseline on first init OR auto-recover if server DB was reset to lower IDs
        if (prevOrder < 0L || (latestOrderId >= 0L && prevOrder > latestOrderId)) {
            editor.putLong(KEY_LAST_ORDER_ID, latestOrderId.coerceAtLeast(0L))
        }
        if (prevRsv < 0L || (latestRsvId >= 0L && prevRsv > latestRsvId)) {
            editor.putLong(KEY_LAST_RSV_ID, latestRsvId.coerceAtLeast(0L))
        }
        editor.apply()
    }

    fun clearAdminPollingState(context: Context) {
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
            .edit()
            .remove(KEY_DEVICE_TOKEN)
            .remove(KEY_PUSH_TOPIC)
            .remove(KEY_LAST_POLL_ERROR)
            .apply()
    }

    fun setPushTopic(context: Context, topic: String) {
        if (topic.isBlank()) return
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
            .edit()
            .putString(KEY_PUSH_TOPIC, topic.trim())
            .apply()
    }

    fun getPushTopic(context: Context): String? =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getString(KEY_PUSH_TOPIC, null)

    fun getAdminToken(context: Context): String? =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getString(KEY_DEVICE_TOKEN, null)

    fun getLastOrderId(context: Context): Long =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getLong(KEY_LAST_ORDER_ID, -1L)

    fun setLastOrderId(context: Context, id: Long, force: Boolean = false) {
        val prefs = context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
        if (force || id > prefs.getLong(KEY_LAST_ORDER_ID, -1L)) {
            prefs.edit().putLong(KEY_LAST_ORDER_ID, id.coerceAtLeast(0L)).apply()
        }
    }

    fun getLastReservationId(context: Context): Long =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getLong(KEY_LAST_RSV_ID, -1L)

    fun setLastReservationId(context: Context, id: Long, force: Boolean = false) {
        val prefs = context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
        if (force || id > prefs.getLong(KEY_LAST_RSV_ID, -1L)) {
            prefs.edit().putLong(KEY_LAST_RSV_ID, id.coerceAtLeast(0L)).apply()
        }
    }

    fun recordPollSuccess(context: Context) {
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
            .edit()
            .putLong(KEY_LAST_POLL_OK_MS, System.currentTimeMillis())
            .remove(KEY_LAST_POLL_ERROR)
            .apply()
    }

    fun recordPollError(context: Context, message: String) {
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE)
            .edit()
            .putString(KEY_LAST_POLL_ERROR, message.take(120))
            .apply()
    }

    fun getLastPollOkMs(context: Context): Long =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getLong(KEY_LAST_POLL_OK_MS, 0L)

    fun getLastPollError(context: Context): String =
        context.getSharedPreferences(PREFS, Context.MODE_PRIVATE).getString(KEY_LAST_POLL_ERROR, "") ?: ""

    fun isBatteryOptimizationIgnored(context: Context): Boolean {
        val pm = context.getSystemService(Context.POWER_SERVICE) as? PowerManager ?: return true
        return pm.isIgnoringBatteryOptimizations(context.packageName)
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

    fun wakeScreenBriefly(context: Context) {
        try {
            val pm = context.getSystemService(Context.POWER_SERVICE) as? PowerManager ?: return
            @Suppress("DEPRECATION")
            val wl = pm.newWakeLock(
                PowerManager.SCREEN_DIM_WAKE_LOCK or PowerManager.ACQUIRE_CAUSES_WAKEUP,
                "kapau99:order_wakeup"
            )
            wl.acquire(3500L)
        } catch (_: Exception) {
            // Safe ignore on restricted devices
        }
    }

    fun playAlertSoundAndVibrate(context: Context) {
        // 1. Strong triple-burst tactile vibration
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

        // 2. Audible native Android notification ringtone played twice ("Ting-tong ... Ting-tong!")
        Thread {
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
                    Thread.sleep(950L)
                    ringtone.stop()
                    ringtone.play()
                    return@Thread
                }
            } catch (_: Exception) {
                // Fall through to ToneGenerator
            }

            try {
                val tone = ToneGenerator(AudioManager.STREAM_NOTIFICATION, 100)
                tone.startTone(ToneGenerator.TONE_PROP_BEEP2, 700)
            } catch (_: Exception) {
                // Ignore audio focus error
            }
        }.start()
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
        wakeScreenBriefly(context)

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
            .setCategory(NotificationCompat.CATEGORY_ALARM)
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
