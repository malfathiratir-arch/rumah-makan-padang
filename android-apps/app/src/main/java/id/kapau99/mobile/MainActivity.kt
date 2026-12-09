package id.kapau99.mobile

import android.Manifest
import android.annotation.SuppressLint
import android.app.Activity
import android.content.Intent
import android.content.pm.PackageManager
import android.graphics.Bitmap
import android.net.Uri
import android.os.Build
import android.os.Bundle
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
    private var lastBackPressedAt = 0L

    private val notifPermissionLauncher = registerForActivityResult(
        ActivityResultContracts.RequestPermission()
    ) { granted ->
        if (granted && BuildConfig.IS_ADMIN_APP) {
            OrderAlertService.ensureRunning(this)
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
        setContentView(R.layout.activity_main)

        configureSystemBars()
        NotificationHelper.ensureChannels(this)

        webView = findViewById(R.id.webView)
        swipeRefresh = findViewById(R.id.swipeRefresh)
        progressBar = findViewById(R.id.progressBar)
        bottomNav = findViewById(R.id.bottomNav)
        navDivider = findViewById(R.id.navDivider)
        splashOverlay = findViewById(R.id.splashOverlay)
        offlineOverlay = findViewById(R.id.offlineOverlay)

        findViewById<MaterialButton>(R.id.btnRetry).setOnClickListener {
            offlineOverlay.visibility = View.GONE
            if (webView.url.isNullOrBlank()) {
                webView.loadUrl(BuildConfig.BASE_URL + BuildConfig.START_PATH)
            } else {
                webView.reload()
            }
        }

        setupWebView()
        setupBottomNavigation()
        setupBackNavigation()
        requestNotificationPermissionIfNeeded()

        if (BuildConfig.IS_ADMIN_APP) {
            OrderAlertService.ensureRunning(this)
        }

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
        super.onPause()
    }

    private fun configureSystemBars() {
        val insetsController = WindowCompat.getInsetsController(window, window.decorView)
        val isLightBar = !BuildConfig.IS_ADMIN_APP
        insetsController.isAppearanceLightStatusBars = isLightBar
        insetsController.isAppearanceLightNavigationBars = isLightBar

        val root = findViewById<View>(R.id.rootContainer)
        ViewCompat.setOnApplyWindowInsetsListener(root) { v, insets ->
            val bars = insets.getInsets(WindowInsetsCompat.Type.systemBars() or WindowInsetsCompat.Type.ime())
            v.setPadding(bars.left, bars.top, bars.right, bars.bottom)
            insets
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

        return BuildConfig.BASE_URL + BuildConfig.START_PATH
    }

    @SuppressLint("SetJavaScriptEnabled")
    private fun setupWebView() {
        val cookieManager = CookieManager.getInstance()
        cookieManager.setAcceptCookie(true)
        cookieManager.setAcceptThirdPartyCookies(webView, true)

        webView.settings.apply {
            javaScriptEnabled = true
            domStorageEnabled = true
            databaseEnabled = true
            allowFileAccess = true
            allowContentAccess = true
            loadsImagesAutomatically = true
            useWideViewPort = true
            loadWithOverviewMode = true
            cacheMode = WebSettings.LOAD_DEFAULT
            mixedContentMode = WebSettings.MIXED_CONTENT_COMPATIBILITY_MODE
            userAgentString = "$userAgentString Kapau99Android/${BuildConfig.VERSION_NAME}"
        }

        if (BuildConfig.IS_ADMIN_APP) {
            webView.addJavascriptInterface(AdminJsBridge(), "KapauAdminBridge")
        } else {
            webView.addJavascriptInterface(CustomerJsBridge(), "KapauCustomerBridge")
        }

        swipeRefresh.setColorSchemeColors(
            ContextCompat.getColor(this, R.color.k99_accent),
            ContextCompat.getColor(this, R.color.k99_primary)
        )
        swipeRefresh.setOnRefreshListener {
            webView.reload()
        }
        swipeRefresh.setOnChildScrollUpCallback { _, _ ->
            webView.scrollY > 0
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
                    fileChooserLauncher.launch(Intent.createChooser(chooserIntent, "Pilih Foto Hidangan"))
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

                // External native apps (WhatsApp, Phone, Email, Google Maps)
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

                // Direct APK downloads open in system browser / download manager
                if (url.contains("/unduh/apk/")) {
                    openExternal(uri)
                    return true
                }

                // Google OAuth must run in Chrome Custom Tab to comply with Google's secure browser policy
                if (!BuildConfig.IS_ADMIN_APP &&
                    uri.host == Uri.parse(BuildConfig.BASE_URL).host &&
                    uri.path == "/auth/google"
                ) {
                    val oauthUri = uri.buildUpon()
                        .appendQueryParameter("app_callback", "1")
                        .build()
                    openInCustomTab(oauthUri)
                    return true
                }

                // Keep KAPAU 99 domain inside the WebView
                val appHost = Uri.parse(BuildConfig.BASE_URL).host
                if (uri.host == appHost) {
                    return false
                }

                // Other external websites open in system browser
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

            val path = if (BuildConfig.IS_ADMIN_APP) {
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
                    else -> "/menu"
                }
            }

            offlineOverlay.visibility = View.GONE
            webView.loadUrl(BuildConfig.BASE_URL + path)
            true
        }
    }

    private fun syncBottomNavWithUrl(url: String) {
        val path = Uri.parse(url).path ?: "/"

        // Hide bottom bar on admin login screen for clean full-screen auth
        val hideBar = BuildConfig.IS_ADMIN_APP && path.startsWith("/admin/login")
        bottomNav.visibility = if (hideBar) View.GONE else View.VISIBLE
        navDivider.visibility = if (hideBar) View.GONE else View.VISIBLE
        if (hideBar) return

        val targetId = if (BuildConfig.IS_ADMIN_APP) {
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
        fun saveDeviceToken(token: String, latestOrderId: String, latestRsvId: String) {
            if (token.isBlank()) return
            val orderId = latestOrderId.toLongOrNull() ?: 0L
            val rsvId = latestRsvId.toLongOrNull() ?: 0L
            NotificationHelper.saveAdminPollingState(applicationContext, token, orderId, rsvId)
            runOnUiThread {
                OrderAlertService.ensureRunning(applicationContext)
            }
        }

        @JavascriptInterface
        fun notifyOrder(orderIdStr: String, title: String, body: String, url: String) {
            val ordId = orderIdStr.toLongOrNull() ?: 0L
            if (ordId > 0L) {
                if (ordId <= NotificationHelper.getLastOrderId(applicationContext)) return
                NotificationHelper.setLastOrderId(applicationContext, ordId)
            }
            val notifId = if (ordId > 0L) 20000 + (ordId % 10000).toInt() else (System.currentTimeMillis() % 10000).toInt()
            NotificationHelper.notifyHighPriority(applicationContext, notifId, title, body, url)
        }

        @JavascriptInterface
        fun notifyReservation(rsvIdStr: String, title: String, body: String, url: String) {
            val rsvId = rsvIdStr.toLongOrNull() ?: 0L
            if (rsvId > 0L) {
                if (rsvId <= NotificationHelper.getLastReservationId(applicationContext)) return
                NotificationHelper.setLastReservationId(applicationContext, rsvId)
            }
            val notifId = if (rsvId > 0L) 30000 + (rsvId % 10000).toInt() else (System.currentTimeMillis() % 10000).toInt()
            NotificationHelper.notifyHighPriority(applicationContext, notifId, title, body, url)
        }

        @JavascriptInterface
        fun updateBadge(count: Int) {
            runOnUiThread {
                val badge = bottomNav.getOrCreateBadge(R.id.nav_tab_2)
                if (count > 0) {
                    badge.isVisible = true
                    badge.number = count
                    badge.backgroundColor = ContextCompat.getColor(this@MainActivity, android.R.color.holo_red_dark)
                } else {
                    badge.isVisible = false
                    badge.clearNumber()
                }
            }
        }
    }

    inner class CustomerJsBridge {
        @JavascriptInterface
        fun notifyStatus(orderIdStr: String, title: String, body: String, url: String) {
            val ordId = orderIdStr.toLongOrNull() ?: 0L
            val notifId = 40000 + ((ordId + System.currentTimeMillis() / 1000L) % 10000).toInt()
            NotificationHelper.notifyHighPriority(applicationContext, notifId, title, body, url)
        }
    }
}
