plugins {
    id("com.android.application")
    id("org.jetbrains.kotlin.android")
}

android {
    namespace = "id.kapau99.mobile"
    compileSdk = 35

    defaultConfig {
        minSdk = 24
        targetSdk = 35
        versionCode = 1
        versionName = "1.0.0"

        buildConfigField("String", "BASE_URL", "\"https://kapau99.onrender.com\"")
    }

    flavorDimensions += "role"

    productFlavors {
        create("pelanggan") {
            dimension = "role"
            applicationId = "id.kapau99.pelanggan"
            buildConfigField("boolean", "IS_ADMIN_APP", "false")
            buildConfigField("String", "START_PATH", "\"/menu\"")
            resValue("string", "app_name", "KAPAU 99")
        }

        create("admin") {
            dimension = "role"
            applicationId = "id.kapau99.admin"
            buildConfigField("boolean", "IS_ADMIN_APP", "true")
            buildConfigField("String", "START_PATH", "\"/admin\"")
            resValue("string", "app_name", "KAPAU 99 Admin")
        }
    }

    signingConfigs {
        create("release") {
            val ksFile = rootProject.file("keystore/kapau99-release.jks")
            if (ksFile.exists()) {
                storeFile = ksFile
                storePassword = System.getenv("K99_KS_PASS") ?: "Kapau99Release2026!"
                keyAlias = "kapau99"
                keyPassword = System.getenv("K99_KS_PASS") ?: "Kapau99Release2026!"
            }
        }
    }

    buildTypes {
        release {
            isMinifyEnabled = true
            isShrinkResources = true
            proguardFiles(
                getDefaultProguardFile("proguard-android-optimize.txt"),
                "proguard-rules.pro"
            )
            val ksFile = rootProject.file("keystore/kapau99-release.jks")
            if (ksFile.exists()) {
                signingConfig = signingConfigs.getByName("release")
            }
        }
        debug {
            isMinifyEnabled = false
        }
    }

    compileOptions {
        sourceCompatibility = JavaVersion.VERSION_17
        targetCompatibility = JavaVersion.VERSION_17
    }

    kotlinOptions {
        jvmTarget = "17"
    }

    buildFeatures {
        buildConfig = true
    }
}

dependencies {
    implementation("androidx.core:core-ktx:1.15.0")
    implementation("androidx.appcompat:appcompat:1.7.0")
    implementation("androidx.swiperefreshlayout:swiperefreshlayout:1.1.0")
    implementation("androidx.browser:browser:1.8.0")
    implementation("com.google.android.material:material:1.12.0")
}
