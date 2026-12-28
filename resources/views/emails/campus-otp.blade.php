<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode OTP Verifikasi Mahasiswa - MABU.ID</title>
</head>
<body style="margin:0;padding:24px;background-color:#f8fafc;font-family:Arial,Helvetica,sans-serif;color:#0f172a;">
    <div style="max-width:520px;margin:0 auto;background:#ffffff;border:1px solid #e2e8f0;border-radius:16px;padding:32px;">
        <h1 style="margin:0 0 8px;font-size:20px;color:#1d4ed8;">Verifikasi Akun Mahasiswa MABU.ID</h1>
        <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#475569;">
            Halo mahasiswa <strong>{{ $campusName }}</strong>, gunakan kode OTP berikut untuk memverifikasi email akun kampus Anda di <strong>MABU.ID</strong>:
        </p>

        <div style="margin:24px 0;padding:18px;text-align:center;background:#eff6ff;border:1px dashed #93c5fd;border-radius:12px;">
            <span style="font-family:monospace;font-size:32px;font-weight:700;letter-spacing:10px;color:#1e3a8a;">
                {{ $otpCode }}
            </span>
        </div>

        <p style="margin:0 0 12px;font-size:13px;line-height:1.6;color:#475569;">
            Kode OTP ini berlaku selama <strong>{{ $expiresInMinutes }} menit</strong>. Jangan bagikan kode ini kepada siapa pun.
        </p>

        <p style="margin:0;font-size:12px;color:#94a3b8;">
            Jika Anda tidak merasa melakukan pendaftaran di MABU.ID, abaikan email ini.
        </p>
    </div>
</body>
</html>
