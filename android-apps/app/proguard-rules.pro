# Keep JS Bridge methods called from KAPAU 99 WebView
-keepclassmembers class id.kapau99.mobile.MainActivity$AdminJsBridge {
    @android.webkit.JavascriptInterface <methods>;
}
-keepclassmembers class id.kapau99.mobile.MainActivity$CustomerJsBridge {
    @android.webkit.JavascriptInterface <methods>;
}
-keepattributes *Annotation*
