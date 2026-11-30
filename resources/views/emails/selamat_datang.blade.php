<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Halo {{ $user->name }},</h2>
    <p>Terima kasih telah mendaftar di <b>Sistem Kas Iuran 17-an</b> menggunakan akun Google (<b>{{ $user->email }}</b>).</p>
    <p>Mulai sekarang Anda dapat memantau transparansi kas iuran dan galeri bukti pembayaran cukup dengan menekan tombol <b>Login dengan Google</b>.</p>
    <p>
        <a href="{{ route('iuran.index') }}" style="background:#0d6efd;color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;">
            Buka Data Iuran Warga
        </a>
    </p>
    <br>
    <p>Salam,<br><b>Panitia 17-an</b></p>
</body>
</html>