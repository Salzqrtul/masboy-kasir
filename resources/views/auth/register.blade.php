<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Member · Martabak Mini Masboy</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&family=Poppins:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<main class="login-bg">
    <div class="login">
        <div class="logo"><img src="{{ asset('images/logo.png') }}" alt="Mas Boy"></div>
        <form method="POST" action="{{ route('register.proses') }}">
            @csrf
            <div class="date">{{ \App\Support\Fmt::tanggal() }}</div>
            <h1 class="judul">Daftar Member</h1>
            <p class="muted" style="font-size:12px">Kumpulkan poin setiap belanja dan tukar dengan reward.</p>

            @if ($errors->any())<div class="flash err" style="margin-top:10px">{{ $errors->first() }}</div>@endif

            <label class="lbl" for="nama">Nama</label>
            <input class="inp" id="nama" name="nama" value="{{ old('nama') }}" required autofocus>

            <label class="lbl" for="no_telepon">No Telepon / WhatsApp</label>
            <input class="inp" id="no_telepon" name="no_telepon" inputmode="tel" value="{{ old('no_telepon') }}" placeholder="0812xxxxxxxx" required>

            <label class="lbl" for="email">Email</label>
            <input class="inp" id="email" type="email" name="email" value="{{ old('email') }}" required>

            <label class="lbl" for="password">Password</label>
            <input class="inp" id="password" type="password" name="password" minlength="6" placeholder="Minimal 6 karakter" required>

            <label class="lbl" for="password_confirmation">Ulangi Password</label>
            <input class="inp" id="password_confirmation" type="password" name="password_confirmation" minlength="6" required>

            <details class="sudah-member" @if (old('no_member')) open @endif>
                <summary>Sudah pernah didaftarkan di kasir?</summary>
                <label class="lbl" for="no_member">No Member (opsional)</label>
                <input class="inp" id="no_member" name="no_member" value="{{ old('no_member') }}" placeholder="Contoh: M002">
                <p class="catatan">Isi No Member dan No Telepon yang sama seperti saat didaftarkan kasir, supaya poin lama Anda ikut tersambung.</p>
            </details>

            <button type="submit" class="btn btn-block" style="margin-top:16px">Daftar &amp; Masuk ›</button>
            <p class="auth-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </form>
    </div>
</main>
</body>
</html>
