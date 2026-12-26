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
            <div class="atau"><span>atau</span></div>
            <a class="btn-google" href="{{ route('google.redirect') }}">
                <svg width="18" height="18" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9 3.5l6.7-6.7C35.6 2.4 30.2 0 24 0 14.6 0 6.5 5.4 2.6 13.2l7.8 6.1C12.3 13.6 17.7 9.5 24 9.5z"/><path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.7c-.6 3-2.2 5.5-4.7 7.2l7.6 5.9c4.4-4.1 6.9-10.1 6.9-17.6z"/><path fill="#FBBC05" d="M10.4 28.7A14.5 14.5 0 0 1 9.5 24c0-1.6.3-3.2.9-4.7l-7.8-6.1A24 24 0 0 0 0 24c0 3.9.9 7.5 2.6 10.8l7.8-6.1z"/><path fill="#34A853" d="M24 48c6.5 0 11.9-2.1 15.9-5.8l-7.6-5.9c-2.1 1.4-4.9 2.3-8.3 2.3-6.3 0-11.7-4.1-13.6-9.8l-7.8 6.1C6.5 42.6 14.6 48 24 48z"/></svg>
                Daftar dengan Google
            </a>
            <p class="auth-link">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </form>
    </div>
</main>
</body>
</html>
