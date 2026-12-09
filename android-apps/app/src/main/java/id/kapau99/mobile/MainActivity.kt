package id.kapau99.mobile

import android.Manifest
import android.annotation.SuppressLint
import android.app.Activity
import android.content.Intent
import android.content.pm.PackageManager
import android.content.res.ColorStateList
import android.graphics.Bitmap
import android.net.Uri
import android.os.Build
import android.os.Bundle
import android.provider.Settings
import android.view.View
import android.webkit.CookieManager
import android.webkit.JavascriptInterface
import android.webkit.ValueCallback
import android.webkit.WebChromeClient
import android.webkit.WebResourceError
import android.webkit.WebResourceRequest
import android.webkit.WebSettings
import android.webkit.WebView
import android.webkit.WebViewClient
import android.widget.ProgressBar
import android.widget.Toast
import androidx.activity.OnBackPressedCallback
import androidx.activity.result.contract.ActivityResultContracts
import androidx.appcompat.app.AppCompatActivity
import androidx.browser.customtabs.CustomTabColorSchemeParams
import androidx.browser.customtabs.CustomTabsIntent
import androidx.core.content.ContextCompat
import androidx.core.view.ViewCompat
import androidx.core.view.WindowCompat
import androidx.core.view.WindowInsetsCompat
import androidx.swiperefreshlayout.widget.SwipeRefreshLayout
import com.google.android.material.bottomnavigation.BottomNavigationView
import com.google.android.material.button.MaterialButton

class MainActivity : AppCompatActivity() {

    private lateinit var rootContainer: View
    private lateinit var webView: WebView
    private lateinit var swipeRefresh: SwipeRefreshLayout
    private lateinit var progressBar: ProgressBar
    private lateinit var bottomNav: BottomNavigationView
    private lateinit var navDivider: View
    private lateinit var splashOverlay: View
    private lateinit var offlineOverlay: View

    private var filePathCallback: ValueCallback<Array<Uri>>? = null
    private var suppressNavSelection = false
    private var initialPageLoaded = false
    private var isAdminMode = false
    private var isNavHiddenByRoute = false
    private var isKeyboardVisible = false
    private var pendingAdminBadgeCount = 0
    private var lastBackPressedAt = 0L

    private val notifPermissionLauncher = registerForActivityResult(
        ActivityResultContracts.RequestPermission()
    ) { granted ->
        if (granted) {
            OrderAlertService.ensureRunningIfAdmin(this)
            Toast.makeText(this, "Notifikasi KAPAU 99 aktif!", Toast.LENGTH_SHORT).show()
        }
    }

    private val fileChooserLauncher = registerForActivityResult(
        ActivityResultContracts.StartActivityForResult()
    ) { result ->
        val callback = filePathCallback
        filePathCallback = null
        if (callback == null) return@registerForActivityResult

        val uris = if (result.resultCode == Activity.RESULT_OK) {
            val data = result.data
            when {
                data?.clipData != null -> {
                    Array(data.clipData!!.itemCount) { i -> data.clipData!!.getItemAt(i).uri }
                }
                data?.data != null -> arrayOf(data.data!!)
                else -> null
            }
        } else {
            null
        }
        callback.onReceiveValue(uris)
    }

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        // Explicit edge-to-edge so IME + systemBars insets are handled ONCE with zero double-padding
        WindowCompat.setDecorFitsSystemWindows(window, false)
        setContentView(R.layout.activity_main)

        rootContainer = findViewById(R.id.rootContainer)
        webView = findViewById(R.id.webView)
        swipeRefresh = findViewById(R.id.swipeRefresh)
        progressBar = findViewById(R.id.progressBar)
        bottomNav = findViewById(R.id.bottomNav)
        navDivider = findViewById(R.id.navDivider)
        splashOverlay = findViewById(R.id.splashOverlay)
        offlineOverlay = findViewById(R.id.offlineOverlay)

        configureWindowInsets()
        applyModeTheme(adminMode = false, force = true)
        NotificationHelper.ensureChannels(this)

        findViewById<MaterialButton>(R.id.btnRetry).setOnClickListener {
            offlineOverlay.visibility = View.GONE
            if (webView.url.isNullOrBlank()) {
                webView.loadUrl(BuildConfig.BASE_URL)
            } else {
                webView.reload()
            }
        }

        setupWebView()
        setupBottomNavigation()
        setupBackNavigation()
        requestNotificationPermissionIfNeeded()

        // Starts background alert service automatically if Admin has signed in on this phone
        OrderAlertService.ensureRunningIfAdmin(this)

        val startUrl = resolveLaunchUrl(intent)
        webView.loadUrl(startUrl)
    }

    override fun onNewIntent(intent: Intent) {
        super.onNewIntent(intent)
        setIntent(intent)
        val url = resolveLaunchUrl(intent)
        if (url.isNotBlank()) {
            offlineOverlay.visibility = View.GONE
            webView.loadUrl(url)
        }
    }

    override fun onPause() {
        CookieManager.getInstance().flush()
        OrderAlertService.ensureRunningIfAdmin(applicationContext)
        super.onPause()
    }

    /**
     * Clean keyboard & edge-to-edge handling:
     * - Applies single bottom inset = max(systemBars.bottom, ime.bottom) (no double resize!)
     * - Automatically hides BottomNavigationView and pauses SwipeRefresh while keyboard is open
     *   so typing in any input field is smooth, unobstructed, and never loses focus.
     */
    private fun configureWindowInsets() {
        ViewCompat.setOnApplyWindowInsetsListener(rootContainer) { v, insets ->
            val systemBars = insets.getInsets(WindowInsetsCompat.Type.systemBars())
            val ime = insets.getInsets(WindowInsetsCompat.Type.ime())
            val imeVisible = insets.isVisible(WindowInsetsCompat.Type.ime())

            val bottomInset = maxOf(systemBars.bottom, ime.bottom)
            v.setPadding(systemBars.left, systemBars.top, systemBars.right, bottomInset)

            if (isKeyboardVisible != imeVisible) {
                isKeyboardVisible = imeVisible
                updateBottomNavVisibility()
                swipeRefresh.isEnabled = !imeVisible
            }

            WindowInsetsCompat.CONSUMED
        }
    }

    private fun updateBottomNavVisibility() {
        val shouldShow = !isNavHiddenByRoute && !isKeyboardVisible
        bottomNav.visibility = if (shouldShow) View.VISIBLE else View.GONE
        navDivider.visibility = if (shouldShow) View.VISIBLE else View.GONE
    }

    private fun applyModeTheme(adminMode: Boolean, force: Boolean = false) {
        if (!force && isAdminMode == adminMode) return
        isAdminMode = adminMode

        val bgColor = ContextCompat.getColor(this, if (adminMode) R.color.k99_admin_bg else R.color.k99_nav_bg)
        val dividerColor = ContextCompat.getColor(this, if (adminMode) R.color.k99_admin_divider else R.color.k99_divider)
        val indicatorColor = ContextCompat.getColor(this, if (adminMode) R.color.k99_admin_nav_indicator else R.color.k99_nav_indicator)
        val tintList = ContextCompat.getColorStateList(
            this,
            if (adminMode) R.color.nav_item_tint_admin else R.color.nav_item_tint
        )

        @Suppress("DEPRECATION")
        window.statusBarColor = bgColor
        @Suppress("DEPRECATION")
        window.navigationBarColor = bgColor

        val insetsController = WindowCompat.getInsetsController(window, window.decorView)
        insetsController.isAppearanceLightStatusBars = !adminMode
        insetsController.isAppearanceLightNavigationBars = !adminMode

        rootContainer.setBackgroundColor(bgColor)
        navDivider.setBackgroundColor(dividerColor)
        bottomNav.setBackgroundColor(bgColor)
        bottomNav.itemIconTintList = tintList
        bottomNav.itemTextColor = tintList
        bottomNav.itemActiveIndicatorColor = ColorStateList.valueOf(indicatorColor)

        suppressNavSelection = true
        bottomNav.menu.clear()
        bottomNav.inflateMenu(if (adminMode) R.menu.bottom_nav_admin else R.menu.bottom_nav_customer)
        suppressNavSelection = false

        if (adminMode) {
            renderAdminBadge(pendingAdminBadgeCount)
        }
    }

    private fun renderAdminBadge(count: Int) {
        if (!isAdminMode) return
        val badge = bottomNav.getOrCreateBadge(R.id.nav_tab_2)
        if (count > 0) {
            badge.isVisible = true
            badge.number = count
            badge.backgroundColor = ContextCompat.getColor(this, android.R.color.holo_red_dark)
        } else {
            badge.isVisible = false
            badge.clearNumber()
        }
    }

    private fun requestNotificationPermissionIfNeeded() {
        if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
            if (ContextCompat.checkSelfPermission(this, Manifest.permission.POST_NOTIFICATIONS)
                != PackageManager.PERMISSION_GRANTED
            ) {
                notifPermissionLauncher.launch(Manifest.permission.POST_NOTIFICATIONS)
            }
        }
    }

    private fun openAppNotificationSettings() {
        try {
            val intent = Intent(Settings.ACTION_APP_NOTIFICATION_SETTINGS).apply {
                putExtra(Settings.EXTRA_APP_PACKAGE, packageName)
            }
            startActivity(intent)
        } catch (_: Exception) {
            try {
                val fallback = Intent(Settings.ACTION_APPLICATION_DETAILS_SETTINGS).apply {
                    data = Uri.fromParts("package", packageName, null)
                }
                startActivity(fallback)
            } catch (_: Exception) {
                // Ignore
            }
        }
    }

    private fun resolveLaunchUrl(intent: Intent?): String {
        val dataUri = intent?.data
        if (dataUri != null && dataUri.scheme == "kapau99" && dataUri.host == "auth") {
            val token = dataUri.getQueryParameter("token")
            if (!token.isNullOrBlank()) {
                return "${BuildConfig.BASE_URL}/auth/app-exchange?token=${Uri.encode(token)}"
            }
        }

        val targetExtra = intent?.getStringExtra(NotificationHelper.EXTRA_TARGET_URL)
        if (!targetExtra.isNullOrBlank() && targetExtra.startsWith(BuildConfig.BASE_URL)) {
            return targetExtra
        }

        return BuildConfig.BASE_URL
    }

    @SuppressLint("SetJavaScriptEnabled")
    private fun setupWebView() {
        val cookieManager = CookieManager.getInstance()
        cookieManager.setAcceptCookie(true)
        cookieManager.setAcceptThirdPartyCookies(webView, true)

        webView.isFocusable = true
        webView.isFocusableInTouchMode = true

        webView.settings.apply {
            javaScriptEnabled = true
            domStorageEnabled = true
            allowFileAccess = true
            allowContentAccess = true
            loadsImagesAutomatically = true
            useWideViewPort = true
            loadWithOverviewMode = true
            mediaPlaybackRequiresUserGesture = false
            cacheMode = WebSettings.LOAD_DEFAULT
            mixedContentMode = WebSettings.MIXED_CONTENT_COMPATIBILITY_MODE
            userAgentString = "$userAgentString Kapau99Android/${BuildConfig.VERSION_NAME}"
        }

        // Unified app exposes BOTH Customer & Admin native bridges
        webView.addJavascriptInterface(AdminJsBridge(), "KapauAdminBridge")
        webView.addJavascriptInterface(CustomerJsBridge(), "KapauCustomerBridge")

        swipeRefresh.setColorSchemeColors(
            ContextCompat.getColor(this, R.color.k99_accent),
            ContextCompat.getColor(this, R.color.k99_primary)
        )
        swipeRefresh.setOnRefreshListener {
            webView.reload()
        }
        swipeRefresh.setOnChildScrollUpCallback { _, _ ->
            isKeyboardVisible || webView.scrollY > 0
        }

        webView.webChromeClient = object : WebChromeClient() {
            override fun onProgressChanged(view: WebView?, newProgress: Int) {
                if (newProgress in 1..99) {
                    progressBar.visibility = View.VISIBLE
                    progressBar.progress = newProgress
                } else {
                    progressBar.visibility = View.GONE
                }
            }

            override fun onShowFileChooser(
                webView: WebView?,
                filePathCallback: ValueCallback<Array<Uri>>?,
                fileChooserParams: FileChooserParams?
            ): Boolean {
                this@MainActivity.filePathCallback?.onReceiveValue(null)
                this@MainActivity.filePathCallback = filePathCallback

                val chooserIntent = Intent(Intent.ACTION_GET_CONTENT).apply {
                    addCategory(Intent.CATEGORY_OPENABLE)
                    type = "image/*"
                }
                return try {
                    fileChooserLauncher.launch(Intent.createChooser(chooserIntent, "Pilih Foto"))
                    true
                } catch (_: Exception) {
                    this@MainActivity.filePathCallback = null
                    false
                }
            }
        }

        webView.webViewClient = object : WebViewClient() {
            override fun shouldOverrideUrlLoading(view: WebView?, request: WebResourceRequest?): Boolean {
                val uri = request?.url ?: return false
                val url = uri.toString()
                val scheme = uri.scheme?.lowercase() ?: ""

                // Native external apps (WhatsApp, Phone, Email, Google Maps)
                if (scheme in listOf("tel", "mailto", "whatsapp", "geo", "intent") ||
                    url.contains("wa.me/") ||
                    url.contains("api.whatsapp.com/") ||
                    url.contains("maps.google.com") ||
                    url.contains("google.com/maps") ||
                    url.contains("maps.app.goo.gl")
                ) {
                    openExternal(uri)
                    return true
                }

                // Direct APK downloads open in system browser
                if (url.contains("/unduh/apk")) {
                    openExternal(uri)
                    return true
                }

                // Google OAuth runs in Chrome Custom Tab and returns via kapau99://auth/callback
                val appHost = Uri.parse(BuildConfig.BASE_URL).host
                if (uri.host == appHost && uri.path == "/auth/google") {
                    val oauthUri = uri.buildUpon()
                        .appendQueryParameter("app_callback", "1")
                        .build()
                    openInCustomTab(oauthUri)
                    return true
                }

                // Keep all KAPAU 99 pages (both customer & admin) inside the unified WebView
                if (uri.host == appHost) {
                    return false
                }

                openExternal(uri)
                return true
            }

            override fun onPageStarted(view: WebView?, url: String?, favicon: Bitmap?) {
                offlineOverlay.visibility = View.GONE
                url?.let { syncBottomNavWithUrl(it) }
            }

            override fun onPageFinished(view: WebView?, url: String?) {
                swipeRefresh.isRefreshing = false
                progressBar.visibility = View.GONE
                CookieManager.getInstance().flush()
                url?.let { syncBottomNavWithUrl(it) }

                // Ensure focused text inputs scroll cleanly above the soft keyboard on Android
                view?.evaluateJavascript(
                    """
                    (function(){
                        if (window.__k99InputFix) return;
                        window.__k99InputFix = true;
                        document.addEventListener('focusin', function(e) {
                            var el = e.target;
                            if (!el) return;
                            var tag = (el.tagName || '').toUpperCase();
                            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') {
                                setTimeout(function() {
                                    try { el.scrollIntoView({ behavior: 'smooth', block: 'center' }); } catch(_) {}
                                }, 260);
                            }
                        }, true);
                    })();
                    """.trimIndent(),
                    null
                )

                if (!initialPageLoaded) {
                    initialPageLoaded = true
                    splashOverlay.animate()
                        .alpha(0f)
                        .setDuration(260L)
                        .withEndAction { splashOverlay.visibility = View.GONE }
                        .start()
                }
            }

            override fun onReceivedError(
                view: WebView?,
                request: WebResourceRequest?,
                error: WebResourceError?
            ) {
                if (request?.isForMainFrame == true) {
                    swipeRefresh.isRefreshing = false
                    splashOverlay.visibility = View.GONE
                    offlineOverlay.visibility = View.VISIBLE
                }
            }
        }
    }

    private fun setupBottomNavigation() {
        bottomNav.setOnItemSelectedListener { item ->
            if (suppressNavSelection) return@setOnItemSelectedListener true

            val path = if (isAdminMode) {
                when (item.itemId) {
                    R.id.nav_tab_1 -> "/admin"
                    R.id.nav_tab_2 -> "/admin/orders"
                    R.id.nav_tab_3 -> "/admin/menu"
                    R.id.nav_tab_4 -> "/admin/reservations"
                    R.id.nav_tab_5 -> "/admin/settings"
                    else -> "/admin"
                }
            } else {
                when (item.itemId) {
                    R.id.nav_tab_1 -> "/"
                    R.id.nav_tab_2 -> "/menu"
                    R.id.nav_tab_3 -> "/pesan"
                    R.id.nav_tab_4 -> "/reservasi"
                    R.id.nav_tab_5 -> "/masuk"
                    else -> "/"
                }
            }

            offlineOverlay.visibility = View.GONE
            webView.loadUrl(BuildConfig.BASE_URL + path)
            true
        }
    }

    private fun syncBottomNavWithUrl(url: String) {
        val path = Uri.parse(url).path ?: "/"

        if (path.startsWith("/admin/login")) {
            applyModeTheme(adminMode = false)
            isNavHiddenByRoute = true
            updateBottomNavVisibility()
            return
        }

        val inAdminArea = path == "/admin" || path.startsWith("/admin/")
        applyModeTheme(adminMode = inAdminArea)
        isNavHiddenByRoute = false
        updateBottomNavVisibility()

        val targetId = if (inAdminArea) {
            when {
                path.startsWith("/admin/orders") -> R.id.nav_tab_2
                path.startsWith("/admin/menu") -> R.id.nav_tab_3
                path.startsWith("/admin/reservations") -> R.id.nav_tab_4
                path.startsWith("/admin/settings") -> R.id.nav_tab_5
                else -> R.id.nav_tab_1
            }
        } else {
            when {
                path.startsWith("/menu") -> R.id.nav_tab_2
                path.startsWith("/pesan") -> R.id.nav_tab_3
                path.startsWith("/reservasi") -> R.id.nav_tab_4
                path.startsWith("/masuk") || path.startsWith("/verifikasi") || path.startsWith("/lupa-sandi") || path.startsWith("/reset-sandi") -> R.id.nav_tab_5
                else -> R.id.nav_tab_1
            }
        }

        if (bottomNav.selectedItemId != targetId) {
            suppressNavSelection = true
            bottomNav.selectedItemId = targetId
            suppressNavSelection = false
        }
    }

    private fun setupBackNavigation() {
        onBackPressedDispatcher.addCallback(this, object : OnBackPressedCallback(true) {
            override fun handleOnBackPressed() {
                if (webView.canGoBack()) {
                    webView.goBack()
                    return
                }
                val now = System.currentTimeMillis()
                if (now - lastBackPressedAt < 2000L) {
                    finish()
                } else {
                    lastBackPressedAt = now
                    Toast.makeText(this@MainActivity, "Tekan sekali lagi untuk keluar", Toast.LENGTH_SHORT).show()
                }
            }
        })
    }

    private fun openInCustomTab(uri: Uri) {
        try {
            val colors = CustomTabColorSchemeParams.Builder()
                .setToolbarColor(ContextCompat.getColor(this, R.color.k99_status_bar))
                .build()
            val customTabs = CustomTabsIntent.Builder()
                .setDefaultColorSchemeParams(colors)
                .setShowTitle(true)
                .build()
            customTabs.launchUrl(this, uri)
        } catch (_: Exception) {
            openExternal(uri)
        }
    }

    private fun openExternal(uri: Uri) {
        try {
            startActivity(Intent(Intent.ACTION_VIEW, uri))
        } catch (_: Exception) {
            Toast.makeText(this, "Tidak ada aplikasi untuk membuka tautan ini.", Toast.LENGTH_SHORT).show()
        }
    }

    inner class AdminJsBridge {
        @JavascriptInterface
        fun savePushTopic(topic: String) {
            if (topic.isBlank()) return
            NotificationHelper.setPushTopic(applicationContext, topic)
        }

        @JavascriptInterface
        fun saveDeviceToken(token: String, latestOrderId: String, latestRsvId: String) {
            if (token.isBlank()) return
            val orderId = latestOrderId.toLongOrNull() ?: 0L
            val rsvId = latestRsvId.toLongOrNull() ?: 0L
            NotificationHelper.saveAdminPollingState(applicationContext, token, orderId, rsvId)
            runOnUiThread {
                OrderAlertService.ensureRunningIfAdmin(applicationContext)
            }
        }

        @JavascriptInterface
        fun clearDeviceToken() {
            NotificationHelper.clearAdminPollingState(applicationContext)
            runOnUiThread {
                OrderAlertService.stop(applicationContext)
                pendingAdminBadgeCount = 0
                renderAdminBadge(0)
            }
        }

        @JavascriptInterface
        fun isNotificationAllowed(): Boolean {
            return NotificationHelper.canPostNotifications(applicationContext)
        }

        @JavascriptInterface
        fun requestNotificationPermission() {
            runOnUiThread {
                if (NotificationHelper.canPostNotifications(applicationContext)) {
                    OrderAlertService.ensureRunningIfAdmin(applicationContext)
                    Toast.makeText(this@MainActivity, "Izin notifikasi sudah aktif!", Toast.LENGTH_SHORT).show()
                } else if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.TIRAMISU) {
                    notifPermissionLauncher.launch(Manifest.permission.POST_NOTIFICATIONS)
                } else {
                    openAppNotificationSettings()
                }
            }
        }

        @JavascriptInterface
        fun openNotificationSettings() {
            runOnUiThread { openAppNotificationSettings() }
        }

        @JavascriptInterface
        fun isBatteryOptimizationIgnored(): Boolean {
            return NotificationHelper.isBatteryOptimizationIgnored(applicationContext)
        }

        @JavascriptInterface
        fun requestIgnoreBatteryOptimizations() {
            runOnUiThread {
                if (NotificationHelper.isBatteryOptimizationIgnored(applicationContext)) {
                    Toast.makeText(this@MainActivity, "Izin latar belakang sudah aktif tanpa batas!", Toast.LENGTH_SHORT).show()
                    OrderAlertService.ensureRunningIfAdmin(applicationContext)
                    return@runOnUiThread
                }
                try {
                    val intent = Intent(Settings.ACTION_REQUEST_IGNORE_BATTERY_OPTIMIZATIONS).apply {
                        data = Uri.parse("package:$packageName")
                    }
                    startActivity(intent)
                } catch (_: Exception) {
                    try {
                        startActivity(Intent(Settings.ACTION_IGNORE_BATTERY_OPTIMIZATION_SETTINGS))
                    } catch (_: Exception) {
                        openAppNotificationSettings()
                    }
                }
            }
        }

        @JavascriptInterface
        fun getDiagnosticsJson(): String {
            val lastOk = NotificationHelper.getLastPollOkMs(applicationContext)
            val agoSec = if (lastOk > 0L) ((System.currentTimeMillis() - lastOk) / 1000L).coerceAtLeast(0L) else -1L
            val obj = org.json.JSONObject().apply {
                put("serviceRunning", OrderAlertService.isRunning)
                put("pushConnected", NtfyStreamListener.isConnected)
                put("notifAllowed", NotificationHelper.canPostNotifications(applicationContext))
                put("batteryUnrestricted", NotificationHelper.isBatteryOptimizationIgnored(applicationContext))
                put("hasToken", !NotificationHelper.getAdminToken(applicationContext).isNullOrEmpty())
                put("lastPollAgoSec", agoSec)
                put("lastError", NotificationHelper.getLastPollError(applicationContext))
            }
            return obj.toString()
        }

        @JavascriptInterface
        fun notifyOrder(orderIdStr: String, title: String, body: String, url: String) {
            val ordId = orderIdStr.toLongOrNull() ?: 0L
            if (ordId > 0L) {
                if (ordId <= NotificationHelper.getLastOrderId(applicationContext)) return
                NotificationHelper.setLastOrderId(applicationContext, ordId)
            }
            val notifId = if (ordId > 0L) 20000 + (ordId % 10000).toInt() else (System.currentTimeMillis() % 10000).toInt()
            NotificationHelper.notifyHighPriority(applicationContext, notifId, title, body, url, playDirectAudio = true)
        }

        @JavascriptInterface
        fun notifyReservation(rsvIdStr: String, title: String, body: String, url: String) {
            val rsvId = rsvIdStr.toLongOrNull() ?: 0L
            if (rsvId > 0L) {
                if (rsvId <= NotificationHelper.getLastReservationId(applicationContext)) return
                NotificationHelper.setLastReservationId(applicationContext, rsvId)
            }
            val notifId = if (rsvId > 0L) 30000 + (rsvId % 10000).toInt() else (System.currentTimeMillis() % 10000).toInt()
            NotificationHelper.notifyHighPriority(applicationContext, notifId, title, body, url, playDirectAudio = true)
        }

        @JavascriptInterface
        fun updateBadge(count: Int) {
            pendingAdminBadgeCount = count
            runOnUiThread {
                renderAdminBadge(count)
            }
        }
    }

    inner class CustomerJsBridge {
        @JavascriptInterface
        fun notifyStatus(orderIdStr: String, title: String, body: String, url: String) {
            val ordId = orderIdStr.toLongOrNull() ?: 0L
            val notifId = 40000 + ((ordId + System.currentTimeMillis() / 1000L) % 10000).toInt()
            NotificationHelper.notifyHighPriority(applicationContext, notifId, title, body, url, playDirectAudio = true)
        }
    }
}
