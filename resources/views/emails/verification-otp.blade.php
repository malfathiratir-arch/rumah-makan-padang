<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kode Verifikasi KAPAU 99</title>
</head>
<body style="margin:0;padding:24px 16px;background-color:#FFFFFF;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1F1914;line-height:1.6;">
    <div style="max-width:480px;margin:0 auto;">
        <p style="margin:0 0 20px;font-family:Georgia,'Times New Roman',serif;font-size:20px;letter-spacing:4px;color:#1F1914;font-weight:600;">
            KAPAU 99
        </p>

        <p style="margin:0 0 12px;font-size:15px;color:#1F1914;">
            Halo {{ $recipientName }},
        </p>

        @if($purpose === \App\Models\EmailOtp::PURPOSE_RESET_PASSWORD)
            <p style="margin:0 0 20px;font-size:14px;color:#44403C;">
                Gunakan kode berikut untuk mengatur ulang kata sandi akun KAPAU 99 Anda:
            </p>
        @else
            <p style="margin:0 0 20px;font-size:14px;color:#44403C;">
                Gunakan kode berikut untuk menyelesaikan verifikasi pendaftaran akun KAPAU 99 Anda:
            </p>
        @endif

        <p style="margin:0 0 20px;padding:16px 20px;background-color:#F7F5F0;border:1px solid #DDD4C6;border-radius:8px;font-family:'Courier New',Courier,monospace;font-size:30px;font-weight:700;letter-spacing:8px;color:#1F1914;text-align:center;">
            {{ $code }}
        </p>

        <p style="margin:0 0 12px;font-size:13px;color:#57534E;">
            Kode ini berlaku selama {{ $expiresMinutes }} menit dan hanya dapat dipakai satu kali. Jangan bagikan kode ini kepada siapa pun.
        </p>

        <p style="margin:24px 0 0;padding-top:16px;border-top:1px solid #E7E5E4;font-size:12px;color:#78716C;">
            KAPAU 99 &middot; Jl. Raya Puncak - Cianjur KM 79, Cisarua, Bogor
        </p>
    </div>
</body>
</html>
