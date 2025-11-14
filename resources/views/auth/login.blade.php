<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <style>
        :root { --brand:#2563eb; --brand-dark:#1d4ed8; }
        body, html { height: 100%; }
        .login-shell { min-height: 100vh; display: grid; grid-template-columns: 1fr; }
        @media (min-width: 992px) { .login-shell { grid-template-columns: 1fr 1fr; } }

        /* Left: blue bubbles background */
        .login-left {
            position: relative; overflow: hidden;
            background: linear-gradient(180deg,#e6f2ff, #cfe9ff);
        }
        .login-left::before, .login-left::after { content:""; position:absolute; border-radius:50%; background:#b7ddff; }
        .login-left::before { width:520px; height:520px; left:-120px; top:-80px; opacity:.6; }
        .login-left::after { width:360px; height:360px; right:-100px; bottom:-60px; opacity:.5; }

        /* Right: form */
        .login-right { display:flex; align-items:center; justify-content:center; padding:40px 24px; }
        .form-box { width:100%; max-width:460px; }
        .brand-title { font-weight:800; font-size:28px; margin-bottom:8px; text-align:center; }
        .brand-sub { color:#6b7280; text-align:center; margin-bottom:24px; }
        .form-label { font-weight:600; }
        .btn-primary { background:var(--brand); border:none; }
        .btn-primary:hover { background:var(--brand-dark); }
        .btn-primary:focus { box-shadow:0 0 0 .2rem rgba(37,99,235,.25); }
        .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(37,99,235,.2); }
        a, .small { color: var(--brand); }
        a:hover { color: var(--brand-dark); }
        .form-check-input { accent-color: var(--brand); }
        .muted { color:#6b7280; }
    </style>
    <script>
        // prevent FOUC of background on slow loads
        document.documentElement.style.visibility = 'hidden';
        window.addEventListener('load', function(){ document.documentElement.style.visibility = 'visible'; });
    </script>
    <!-- Open Graph for nicer previews -->
    <meta property="og:title" content="Login" />
    <meta property="og:type" content="website" />
    <meta property="og:image" content="{{ url('/images/515436993_1144062507751834_1121995578908054166_n.png') }}" />
    <meta property="og:url" content="{{ url('/login') }}" />
</head>
<body>
    <section class="login-shell">
        <div class="login-left d-none d-lg-block"></div>
        <div class="login-right">
            <div class="form-box">
                <div class="brand-title">EduAxis Academy</div>
                <div class="brand-sub">Sign in to your account</div>

                <form method="post" action="{{ route('login.attempt') }}" class="vstack gap-3">
                    @csrf
                    <div>
                        <label class="form-label">User</label>
                        <input class="form-control" type="text" name="login" placeholder="Enter your username or email" required>
                    </div>
                    <div>
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" placeholder="••••••••" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Remember me</label>
                    </div>
                        <a href="#" class="small">Forgot password?</a>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Sign in</button>
                </form>
                <div class="text-center mt-4">
                    <span class="muted">Don't have an account?</span>
                    <a href="#">Sign up</a>
                </div>
            </div>
        </div>
    </section>

    <script src="{{ mix('js/app.js') }}"></script>
</body>
</html>


