<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — SiPeron</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<script src="{{ asset('js/admin.js') }}" defer></script>
</head>
<body class="admin-body">
    <div class="auth-wrap">
        <form method="POST" action="{{ route('login.submit') }}" class="auth-card">
            @csrf
            <h1 style="margin:0 0 6px;font-size:22px;">Masuk SiPeron</h1>
            <p style="margin:0 0 16px;color:#64748b;font-size:13px;">Gunakan akun admin yang sudah di-seed.</p>

            @if ($errors->any())
                <div style="color:#dc2626;font-size:13px;margin-bottom:12px;">{{ $errors->first() }}</div>
            @endif

            <label style="font-size:13px;">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="auth-field" required>

            <label style="font-size:13px;">Password</label>
            <input type="password" name="password" class="auth-field" required>

            <button type="submit" class="btn btn-primary" style="width:100%;padding:10px;">Masuk</button>
        </form>
    </div>
</body>
</html>