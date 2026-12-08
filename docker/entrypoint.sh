#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Sesuaikan port Apache dengan env PORT dari Render.com
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/\${PORT}/${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Gunakan RENDER_EXTERNAL_URL otomatis jika APP_URL belum diset
if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
fi

# Pastikan APP_KEY selalu valid untuk AES-256-CBC (termasuk jika berasal dari Render generateValue)
export APP_KEY="$(php -r '
    $raw = getenv("APP_KEY") ?: "";
    if ($raw === "") {
        echo "base64:" . base64_encode(random_bytes(32));
    } elseif (str_starts_with($raw, "base64:") && strlen(base64_decode(substr($raw, 7), true) ?: "") === 32) {
        echo $raw;
    } elseif (strlen($raw) === 32) {
        echo $raw;
    } else {
        echo "base64:" . base64_encode(hash("sha256", $raw, true));
    }
')"

# Pastikan direktori storage & permissions siap
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/app/public/menu storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Jika memakai SQLite (default instan tanpa DB eksternal), buat file jika belum ada
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    SQLITE_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    if [ ! -f "$SQLITE_FILE" ]; then
        mkdir -p "$(dirname "$SQLITE_FILE")"
        touch "$SQLITE_FILE"
    fi
    chown www-data:www-data "$SQLITE_FILE"
fi

# Symlink storage/public
php artisan storage:link --force || true

# Jalankan migrasi otomatis
php artisan migrate --force

# Jalankan seeder awal hanya jika tabel users masih kosong (idempoten)
USER_COUNT="$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo App\Models\User::count();
' 2>/dev/null || echo "0")"

if [ "${USER_COUNT:-0}" = "0" ]; then
    echo "[KAPAU 99] Database kosong — menjalankan seeder awal (admin, 22 menu, 4 meja, pengaturan)..."
    php artisan db:seed --force
fi

# Optimasi cache produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[KAPAU 99] Menjalankan server Apache di port ${PORT}..."
exec apache2-foreground
