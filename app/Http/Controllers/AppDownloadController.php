<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AppDownloadController extends Controller
{
    public const VERSION = '1.0.0';

    /**
     * @var array<string, array{filename: string, label: string, package_id: string}>
     */
    private const VARIANTS = [
        'pelanggan' => [
            'filename' => 'KAPAU99-Pelanggan.apk',
            'label' => 'KAPAU 99 — Aplikasi Pelanggan',
            'package_id' => 'id.kapau99.pelanggan',
        ],
        'admin' => [
            'filename' => 'KAPAU99-Admin.apk',
            'label' => 'KAPAU 99 Admin — Panel Pengelola & Dapur',
            'package_id' => 'id.kapau99.admin',
        ],
    ];

    public function index(): View
    {
        $apps = [];

        foreach (self::VARIANTS as $key => $meta) {
            $path = public_path('downloads/'.$meta['filename']);
            $exists = is_file($path);
            $bytes = $exists ? (int) filesize($path) : 0;

            $apps[$key] = [
                'key' => $key,
                'filename' => $meta['filename'],
                'label' => $meta['label'],
                'package_id' => $meta['package_id'],
                'version' => self::VERSION,
                'available' => $exists && $bytes > 0,
                'size_bytes' => $bytes,
                'size_label' => $bytes > 0 ? $this->formatBytes($bytes) : 'Sedang disiapkan',
                'updated_at' => $exists ? date('d M Y', (int) filemtime($path)) : null,
                'download_url' => route('apps.download', ['variant' => $key]),
            ];
        }

        return view('apps', [
            'customerApp' => $apps['pelanggan'],
            'adminApp' => $apps['admin'],
        ]);
    }

    public function download(string $variant): BinaryFileResponse
    {
        abort_unless(isset(self::VARIANTS[$variant]), 404);

        $filename = self::VARIANTS[$variant]['filename'];
        $path = public_path('downloads/'.$filename);

        abort_unless(File::exists($path), 404, 'File APK belum tersedia di server.');

        return response()->download($path, $filename, [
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
