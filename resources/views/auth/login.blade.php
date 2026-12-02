
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - Tel-Find</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
            font-family: 'Poppins', sans-serif;
            color: #171717;
        }

        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 71.5% 28.5%;
            background: #efefef;
        }

        /* LEFT PANEL */

        .visual-panel {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: flex-end;
            padding: 44px;
            overflow: hidden;
            color: white;
            background: linear-gradient(
                115deg,
                #a90000 0%,
                #d71920 65%,
                #ff3434 100%
            );
        }

        .visual-panel::after {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(
                ellipse at bottom right,
                rgba(255, 80, 80, .25),
                transparent 65%
            );
        }

        .school-copy {
            position: relative;
            z-index: 1;
        }

        .school-copy h1 {
            font-size: 36px;
            font-weight: 800;
            margin: 0 0 12px;
            line-height: 1.2;
        }

        .school-copy p {
            font-size: 16px;
            margin: 0;
            font-weight: 400;
        }

        /* RIGHT PANEL */

        .form-panel {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 35px;
            background: #efefef;
        }

        .form-inner {
            width: 100%;
            max-width: 400px;
        }

        /* BRAND */

        .brand {
            text-align: center;
            margin-bottom: 26px;
        }

        .brand-name {
            font-size: 48px;
            font-weight: 800;
            letter-spacing: -1.8px;
            line-height: 1;
        }

        .brand-name span {
            color: #ff0000;
        }

        .brand-tag {
            font-size: 10px;
            letter-spacing: 5px;
            font-weight: 600;
            margin-top: 13px;
            color: #555;
        }

        .intro {
            text-align: center;
            font-size: 13px;
            color: #444;
            margin-bottom: 25px;
        }

        /* ALERT */

        .alert {
            border-radius: 6px;
            padding: 11px 14px;
            margin-bottom: 14px;
            font-size: 13px;
        }

        .alert-success {
            background: #e8f5e9;
            color: #1b5e20;
        }

        .alert-error {
            background: #ffebee;
            color: #b71c1c;
        }

        /* FORM */

        .field {
            margin-bottom: 15px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .field input {
            width: 100%;
            height: 50px;
            padding: 0 14px;
            border: 1px solid #c5c5c5;
            border-radius: 6px;
            background: #e8f0fe;
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .field input:focus {
            border-color: #b30000;
            box-shadow: 0 0 0 3px rgba(179, 0, 0, .1);
        }

        .error-text {
            font-size: 12px;
            color: #b71c1c;
            margin-top: 5px;
        }

        /* BUTTON */

        .submit {
            display: block;
            width: 145px;
            height: 46px;
            margin: 26px auto 0;
            border: none;
            border-radius: 30px;
            background: #ff0000;
            color: white;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .submit:hover {
            background: #d90000;
            transform: translateY(-1px);
        }

        .foot {
            text-align: center;
            margin-top: 42px;
            color: #888;
            font-size: 11px;
        }

        .foot b {
            color: #ff0000;
        }

        /* RESPONSIVE */

        @media(max-width: 900px) {
            .login-page {
                grid-template-columns: 1fr;
            }

            .visual-panel {
                min-height: 210px;
                padding: 28px;
            }

            .form-panel {
                min-height: calc(100vh - 210px);
            }
        }

        @media(max-width: 480px) {
            .visual-panel {
                min-height: 170px;
                padding: 24px;
            }

            .school-copy h1 {
                font-size: 25px;
            }

            .school-copy p {
                font-size: 13px;
            }

            .form-panel {
                padding: 30px 24px;
            }

            .brand-name {
                font-size: 42px;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <section class="visual-panel">
        <div class="school-copy">
            <h1>SMK Telkom Purwokerto</h1>
            <p>School Lost and Found</p>
        </div>
    </section>

    <main class="form-panel">

        <div class="form-inner">

            <div class="brand">
                <div class="brand-name">
                    Tel<span>-</span>Find
                </div>

                <div class="brand-tag">
                    LOST &amp; FOUND
                </div>
            </div>

            <p class="intro">
                Masukkan email dan kata sandi admin untuk masuk.
            </p>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="email@contoh.com"
                        autocomplete="username"
                        required
                    >

                    @error('email')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        autocomplete="current-password"
                        required
                    >

                    @error('password')
                        <div class="error-text">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="submit">
                    MASUK
                </button>

            </form>

            <div class="foot">
                Powered by <b>Tel-Find</b>
            </div>

        </div>

    </main>

</div>

</body>
</html>
