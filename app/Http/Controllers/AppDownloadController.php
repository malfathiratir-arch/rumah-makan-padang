<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AppDownloadController extends Controller
{
    public const VERSION = '1.3.0';

    public const FILENAME = 'KAPAU99.apk';

    public const PACKAGE_ID = 'id.kapau99.app';

    public function index(): View
    {
        $path = public_path('downloads/'.self::FILENAME);
        $exists = is_file($path);
        $bytes = $exists ? (int) filesize($path) : 0;

        $app = [
            'filename' => self::FILENAME,
            'label' => 'KAPAU 99',
            'package_id' => self::PACKAGE_ID,
            'version' => self::VERSION,
            'available' => $exists && $bytes > 0,
            'size_bytes' => $bytes,
            'size_label' => $bytes > 0 ? $this->formatBytes($bytes) : 'Sedang disiapkan',
            'updated_at' => $exists ? date('d M Y', (int) filemtime($path)) : null,
            'download_url' => route('apps.download'),
        ];

        return view('apps', [
            'app' => $app,
        ]);
    }

    public function download(?string $variant = null): BinaryFileResponse
    {
        $path = public_path('downloads/'.self::FILENAME);

        abort_unless(File::exists($path), 404, 'File APK belum tersedia di server.');

        return response()->download($path, self::FILENAME, [
            'Content-Type' => 'application/vnd.android.package-archive',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
        ]);
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.').' MB';
        }

        return number_format(max(1, (int) round($bytes / 1024)), 0, ',', '.').' KB';
    }
}
