<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tel-Find</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Poppins', Arial, sans-serif; }
        .wrap { display: flex; min-height: 100vh; }
        .left { flex: 1; background: linear-gradient(135deg, #8e0000, #ff3b3b); color: #fff; padding: 40px; display: flex; flex-direction: column; justify-content: flex-end; }
        .left h2 { font-size: 34px; margin: 0 0 8px; }
        .left p { margin: 0; opacity: .9; }
        .right { width: 440px; background: #efefef; padding: 48px 40px; display: flex; flex-direction: column; justify-content: center; }
        .brand { font-size: 44px; font-weight: 700; letter-spacing: 1px; text-align: center; color: #1a1a1a; }
        .brand span { color: #e60000; }
        .brand small { display: block; font-size: 11px; letter-spacing: 5px; color: #555; font-weight: 600; }
        .hint { text-align: center; font-size: 13px; color: #555; margin: 20px 0 24px; }
        label { display: block; font-size: 13px; font-weight: 600; margin: 14px 0 6px; }
        input { width: 100%; padding: 12px; border: 1px solid #bbb; border-radius: 6px; background: #f7f7f7; font-family: inherit; }
        .btn { display: block; margin: 24px auto 0; background: #ff0000; color: #fff; border: 0; border-radius: 20px; padding: 10px 40px; font-weight: 700; cursor: pointer; font-family: inherit; }
        .alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 12px; font-size: 13px; }
        .alert-success { background: #e8f5e9; color: #1b5e20; }
        .alert-error { background: #ffebee; color: #b71c1c; }
        .error-text { color: #b71c1c; font-size: 12px; margin-top: 4px; }
        .foot { text-align: center; font-size: 11px; color: #777; margin-top: 40px; }
        .foot b { color: #e60000; }
        @media (max-width: 800px) { .left { display: none; } .right { width: 100%; } }
    </style>
</head>
<body>
<div class="wrap">
    <div class="left">
        <h2>SMK Telkom Purwokerto</h2>
        <p>Backoffice Tel-Find, School Lost and Found</p>
    </div>

    <div class="right">
        <div class="brand">Tel<span>-</span>Find<small>LOST &amp; FOUND</small></div>
        <p class="hint">Masukkan email dan kata sandi admin untuk masuk.</p>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <label for="email">Email</label>
            <input type="text" id="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com">
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Password">
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn">MASUK</button>
        </form>

        <div class="foot">Powered by <b>Tel-Find</b></div>
    </div>
</div>
</body>
</html>