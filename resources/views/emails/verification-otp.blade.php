<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kode Verifikasi KAPAU 99</title>
</head>
<body style="margin:0;padding:0;background-color:#F6F2EA;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#1F1914;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#F6F2EA;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:520px;background-color:#FFFFFF;border:1px solid #DDD4C6;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="background-color:#18130F;padding:28px 32px;text-align:center;">
                            <div style="font-family:Georgia,'Times New Roman',serif;font-size:24px;letter-spacing:6px;color:#F6F2EA;font-weight:600;">
                                KAPAU 99
                            </div>
                            <div style="font-size:10px;letter-spacing:3px;text-transform:uppercase;color:#C6A266;margin-top:6px;">
                                Nagari Kapau &middot; Cisarua, Puncak
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 12px;font-size:15px;color:#1F1914;">
                                Halo <strong>{{ $recipientName }}</strong>,
                            </p>
                            @if($purpose === \App\Models\EmailOtp::PURPOSE_RESET_PASSWORD)
                                <p style="margin:0 0 24px;font-size:14px;line-height:1.65;color:#5C5045;">
                                    Kami menerima permintaan untuk mengatur ulang kata sandi akun KAPAU 99 Anda. Masukkan kode verifikasi 6 digit berikut di halaman <strong>Reset Kata Sandi</strong>:
                                </p>
                            @else
                                <p style="margin:0 0 24px;font-size:14px;line-height:1.65;color:#5C5045;">
                                    Terima kasih telah mendaftar di KAPAU 99. Untuk menyelesaikan langkah verifikasi kedua dan mulai memesan, masukkan kode verifikasi 6 digit berikut:
                                </p>
                            @endif

                            <div style="background-color:#FAF8F4;border:1px dashed #B8955A;border-radius:12px;padding:20px;text-align:center;margin:0 0 24px;">
                                <div style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#8A7D70;margin-bottom:8px;">
                                    Kode Verifikasi Anda
                                </div>
                                <div style="font-family:'Courier New',Courier,monospace;font-size:34px;font-weight:700;letter-spacing:10px;color:#00884E;padding-left:10px;">
                                    {{ $code }}
                                </div>
                            </div>

                            <p style="margin:0 0 12px;font-size:13px;line-height:1.6;color:#5C5045;">
                                Kode ini berlaku selama <strong>{{ $expiresMinutes }} menit</strong> dan hanya dapat digunakan satu kali. Demi keamanan, jangan bagikan kode ini kepada siapa pun.
                            </p>
                            <p style="margin:0;font-size:12px;line-height:1.6;color:#8A7D70;">
                                Jika Anda tidak merasa melakukan permintaan ini, abaikan saja email ini.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color:#FAF8F4;border-top:1px solid #DDD4C6;padding:18px 32px;text-align:center;font-size:11px;color:#8A7D70;">
                            KAPAU 99 &middot; Jl. Raya Puncak - Cianjur KM 79, Leuwimalang, Cisarua, Bogor<br>
                            WhatsApp: 0852 1152 7903
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
