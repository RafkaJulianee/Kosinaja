<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subjectLine ?? 'Kode OTP Kosin Aja' }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f4f6fa;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6fa;padding:36px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:440px;background-color:#ffffff;border-radius:24px;border:1px solid #e2e8f0;box-shadow:0 12px 30px rgba(15,23,42,0.06);">
                    <tr>
                        <td align="center" style="padding:36px 32px 28px;text-align:center;">
                            {{-- Judul & Badge seperti halaman web --}}
                            <div style="font-size:20px;font-weight:800;letter-spacing:-0.02em;color:#0f172a;margin-bottom:12px;">
                                Kosin Aja
                            </div>
                            <div style="display:inline-block;padding:5px 14px;border-radius:999px;background-color:#eff6ff;border:1px solid #bfdbfe;color:#1d4ed8;font-size:11px;font-weight:700;">
                                {{ $badge ?? 'Verifikasi Keamanan Email' }}
                            </div>

                            <h1 style="margin:14px 0 8px;font-size:20px;font-weight:800;color:#0f172a;letter-spacing:-0.01em;">
                                Kode OTP Anda
                            </h1>
                            <p style="margin:0 0 22px;font-size:13px;line-height:1.6;color:#64748b;">
                                Halo <strong style="color:#0f172a;">{{ $nama ?? 'Pengguna' }}</strong>,<br>
                                {{ $intro ?? 'Gunakan 6 digit kode di bawah ini untuk verifikasi akun Kosin Aja Anda:' }}
                            </p>

                            {{-- Kotak Kode OTP persis gaya input web --}}
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin:0 auto 16px;">
                                <tr>
                                    <td align="center" style="background-color:#f8fafc;border:1px solid #cbd5e1;border-radius:16px;padding:16px 20px;">
                                        <span style="font-size:30px;font-weight:800;letter-spacing:10px;padding-left:10px;color:#0f172a;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
                                            {{ $otp }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 20px;font-size:12px;color:#64748b;">
                                Kode berlaku selama <strong style="color:#0f172a;">10 menit</strong>.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-top:1px solid #f1f5f9;">
                                <tr>
                                    <td align="center" style="padding-top:18px;">
                                        <p style="margin:0;font-size:11.5px;line-height:1.5;color:#94a3b8;">
                                            Jangan bagikan kode ini kepada siapa pun. Abaikan email ini jika Anda tidak merasa melakukan permintaan.
                                        </p>
                                        <p style="margin:8px 0 0;font-size:11.5px;color:#64748b;">
                                            Salam, <strong style="color:#0f172a;">Tim Kosin Aja</strong>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
