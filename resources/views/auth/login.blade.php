<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Martabak Mini Masboy</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&family=Poppins:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<main class="login-bg">
    <div class="login">
        <div class="logo"><img src="{{ asset('images/logo.png') }}" alt="Mas Boy"></div>
        <form method="POST" action="{{ route('login.proses') }}">
            @csrf
            <div class="date">{{ \App\Support\Fmt::tanggal() }}</div>
            <h1 class="judul">Masuk</h1>

            @if ($errors->any())<div class="flash err">{{ $errors->first() }}</div>@endif

            <label class="lbl" for="email">Email</label>
            <input class="inp" id="email" type="email" name="email" value="{{ old('email') }}" placeholder="masboy@mail.com" required autofocus>

            <label class="lbl" for="password">Password</label>
            <input class="inp" id="password" type="password" name="password" placeholder="••••••" required>

            <label class="lbl" for="role">Role</label>
            <select class="inp" id="role" name="role">
                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                <option value="kasir" @selected(old('role') === 'kasir')>Kasir</option>
                <option value="customer" @selected(old('role') === 'customer')>Customer</option>
            </select>

            <button type="submit" class="btn btn-block" style="margin-top:14px">Masuk ›</button>
            <p class="auth-link">Belum jadi member? <a href="{{ route('register') }}">Daftar sekarang</a></p>
        </form>
    </div>
</main>
</body>
</html>
