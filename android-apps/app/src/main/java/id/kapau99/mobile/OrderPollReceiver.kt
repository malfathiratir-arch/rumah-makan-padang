package id.kapau99.mobile

import android.app.AlarmManager
import android.app.PendingIntent
import android.content.BroadcastReceiver
import android.content.Context
import android.content.Intent
import android.os.Build
import android.os.SystemClock
import java.util.concurrent.Executors

/**
 * Hardware-clock AlarmManager receiver that wakes the CPU even during Android Doze / screen-off
 * to check for incoming KAPAU 99 orders and revive the foreground monitor if OEM killed it.
 */
class OrderPollReceiver : BroadcastReceiver() {

    override fun onReceive(context: Context, intent: Intent?) {
        val appCtx = context.applicationContext
        if (NotificationHelper.getAdminToken(appCtx).isNullOrEmpty()) {
            cancel(appCtx)
            return
        }

        val action = intent?.action
        if (action == Intent.ACTION_BOOT_COMPLETED || action == Intent.ACTION_MY_PACKAGE_REPLACED) {
            OrderAlertService.ensureRunningIfAdmin(appCtx)
            scheduleNext(appCtx, ALARM_INTERVAL_MS)
            return
        }

        val pendingResult = goAsync()
        executor.execute {
            try {
                OrderPoller.pollOnce(appCtx)
            } finally {
                if (!NotificationHelper.getAdminToken(appCtx).isNullOrEmpty()) {
                    scheduleNext(appCtx, ALARM_INTERVAL_MS)
                }
                pendingResult.finish()
            }
        }
    }

    companion object {
        const val ACTION_POLL_TICK = "id.kapau99.mobile.ACTION_POLL_TICK"
        private const val REQUEST_CODE = 9942
        private const val ALARM_INTERVAL_MS = 15_000L
        private val executor = Executors.newSingleThreadExecutor()

        private fun buildPendingIntent(context: Context): PendingIntent {
            val intent = Intent(context.applicationContext, OrderPollReceiver::class.java).apply {
                action = ACTION_POLL_TICK
            }
            return PendingIntent.getBroadcast(
                context.applicationContext,
                REQUEST_CODE,
                intent,
                PendingIntent.FLAG_UPDATE_CURRENT or PendingIntent.FLAG_IMMUTABLE
            )
        }

        fun scheduleNext(context: Context, delayMs: Long = ALARM_INTERVAL_MS) {
            val appCtx = context.applicationContext
            if (NotificationHelper.getAdminToken(appCtx).isNullOrEmpty()) return

            val alarmManager = appCtx.getSystemService(Context.ALARM_SERVICE) as? AlarmManager ?: return
            val triggerAt = SystemClock.elapsedRealtime() + delayMs
            val pi = buildPendingIntent(appCtx)

            try {
                if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.S) {
                    if (alarmManager.canScheduleExactAlarms()) {
                        alarmManager.setExactAndAllowWhileIdle(AlarmManager.ELAPSED_REALTIME_WAKEUP, triggerAt, pi)
                    } else {
                        alarmManager.setAndAllowWhileIdle(AlarmManager.ELAPSED_REALTIME_WAKEUP, triggerAt, pi)
                    }
                } else if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.M) {
                    alarmManager.setExactAndAllowWhileIdle(AlarmManager.ELAPSED_REALTIME_WAKEUP, triggerAt, pi)
                } else {
                    alarmManager.setExact(AlarmManager.ELAPSED_REALTIME_WAKEUP, triggerAt, pi)
                }
            } catch (_: Exception) {
                try {
                    if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.M) {
                        alarmManager.setAndAllowWhileIdle(AlarmManager.ELAPSED_REALTIME_WAKEUP, triggerAt, pi)
                    } else {
                        alarmManager.set(AlarmManager.ELAPSED_REALTIME_WAKEUP, triggerAt, pi)
                    }
                } catch (_: Exception) {
                    // Ignore alarm quota restriction
                }
            }
        }

        fun cancel(context: Context) {
            val alarmManager = context.applicationContext.getSystemService(Context.ALARM_SERVICE) as? AlarmManager ?: return
            try {
                alarmManager.cancel(buildPendingIntent(context))
            } catch (_: Exception) {
                // Ignore
            }
        }
    }
}
