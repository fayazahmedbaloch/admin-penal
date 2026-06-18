<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AirBrush Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(255, 122, 24, 0.28), transparent 28%),
                radial-gradient(circle at top right, rgba(91, 124, 250, 0.28), transparent 30%),
                linear-gradient(135deg, #0f172a 0%, #111827 45%, #1e1b4b 100%);
            color: #fff;
            overflow-x: hidden;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
            position: relative;
        }

        .blur-circle {
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.55;
            z-index: 0;
        }

        .blur-one {
            background: #ff7a18;
            top: -80px;
            left: -70px;
        }

        .blur-two {
            background: #5b7cfa;
            bottom: -90px;
            right: -70px;
        }

        .login-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1080px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 32px;
            overflow: hidden;
            box-shadow: 0 35px 90px rgba(0, 0, 0, 0.38);
            backdrop-filter: blur(22px);
        }

        .login-left {
            padding: 55px;
            background:
                linear-gradient(135deg, rgba(255, 122, 24, 0.17), rgba(91, 124, 250, 0.12)),
                rgba(255, 255, 255, 0.03);
            position: relative;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 60px;
        }

        .brand-logo {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: linear-gradient(135deg, #ff7a18, #ff3d71, #5b7cfa);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            color: #fff;
            box-shadow: 0 18px 45px rgba(255, 122, 24, 0.35);
        }

        .brand-text h3 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .brand-text p {
            margin: 2px 0 0;
            color: #cbd5e1;
            font-size: 13px;
        }

        .welcome-title {
            font-size: 52px;
            line-height: 0.98;
            font-weight: 850;
            letter-spacing: -0.07em;
            margin-bottom: 22px;
        }

        .welcome-title span {
            display: block;
            background: linear-gradient(135deg, #fb923c, #f43f5e, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .welcome-text {
            color: #cbd5e1;
            font-size: 16px;
            line-height: 1.75;
            max-width: 480px;
            margin-bottom: 34px;
        }

        .feature-list {
            display: grid;
            gap: 14px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .feature-icon {
            width: 38px;
            height: 38px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.12);
            font-size: 18px;
            flex-shrink: 0;
        }

        .feature-item strong {
            display: block;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .feature-item span {
            color: #cbd5e1;
            font-size: 12px;
        }

        .login-right {
            padding: 55px 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.96);
            color: #0f172a;
        }

        .login-card {
            width: 100%;
            max-width: 410px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-avatar {
            width: 72px;
            height: 72px;
            margin: 0 auto 18px;
            border-radius: 24px;
            background: linear-gradient(135deg, #ff7a18, #ff3d71, #5b7cfa);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            box-shadow: 0 18px 45px rgba(91, 124, 250, 0.28);
        }

        .login-header h4 {
            font-size: 26px;
            font-weight: 850;
            letter-spacing: -0.05em;
            margin-bottom: 7px;
        }

        .login-header p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }

        .form-control {
            height: 52px;
            border-radius: 15px;
            border: 1px solid #dbe3ef;
            background: #f8fafc;
            font-size: 14px;
            padding: 12px 15px;
            transition: all 0.22s ease;
        }

        .form-control:focus {
            background: #fff;
            border-color: #5b7cfa;
            box-shadow: 0 0 0 4px rgba(91, 124, 250, 0.12);
        }

        .password-wrap {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 13px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .form-check-input {
            border-radius: 6px;
            border-color: #cbd5e1;
        }

        .form-check-input:checked {
            background-color: #5b7cfa;
            border-color: #5b7cfa;
        }

        .form-check-label {
            color: #475569;
            font-size: 14px;
        }

        .btn-login-submit {
            width: 100%;
            height: 54px;
            border-radius: 16px;
            border: none;
            background: linear-gradient(135deg, #ff7a18, #ff3d71, #5b7cfa);
            color: #fff;
            font-size: 15px;
            font-weight: 800;
            box-shadow: 0 18px 45px rgba(91, 124, 250, 0.28);
            transition: all 0.25s ease;
        }

        .btn-login-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 60px rgba(91, 124, 250, 0.35);
            color: #fff;
        }

        .alert {
            border-radius: 16px;
            font-size: 13px;
            border: none;
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 22px;
            width: 100%;
            text-decoration: none;
            color: #64748b;
            font-size: 13px;
            font-weight: 700;
        }

        .back-home:hover {
            color: #5b7cfa;
        }

        .footer-note {
            margin-top: 28px;
            text-align: center;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 900px) {
            .login-container {
                grid-template-columns: 1fr;
                max-width: 520px;
            }

            .login-left {
                padding: 36px;
            }

            .brand-box {
                margin-bottom: 34px;
            }

            .welcome-title {
                font-size: 38px;
            }

            .login-right {
                padding: 38px 28px;
            }
        }

        @media (max-width: 520px) {
            .login-wrapper {
                padding: 15px;
            }

            .login-container {
                border-radius: 24px;
            }

            .login-left {
                padding: 28px 22px;
            }

            .login-right {
                padding: 32px 20px;
            }

            .welcome-title {
                font-size: 34px;
            }

            .feature-item {
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="blur-circle blur-one"></div>
        <div class="blur-circle blur-two"></div>

        <div class="login-container">
            <div class="login-left">
                <div class="brand-box">
                    <!-- <div class="brand-logo">AB</div> -->
                    <div class="brand-text">
                        <img src="{{ asset('logo.png') }}" alt="AirBrush Admin Logo" width="200px" height="80">

                    </div>
                </div>

                <h1 class="welcome-title">
                    Welcome Back
                    <span>Admin Team</span>
                </h1>

                <p class="welcome-text">
                    Manage custom airbrush orders, production queue, design samples,
                    SMS updates, label printing, and pickup tracking from one professional dashboard.
                </p>

                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-icon">📦</div>
                        <div>
                            <strong>Order Queue</strong>
                            <span>Track pending, production, completed, and picked up orders.</span>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">🎨</div>
                        <div>
                            <strong>Design Manager</strong>
                            <span>Manage seasonal designs and customer-facing gallery.</span>
                        </div>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon">💬</div>
                        <div>
                            <strong>SMS Updates</strong>
                            <span>Notify customers when orders are received or ready.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="login-right">
                <div class="login-card">
                    <div class="login-header">
                        <div class="login-avatar">AB</div>
                        <h4>Login to Dashboard</h4>
                        <p>Please sign in to continue to your dashboard.</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger mb-4">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('status'))
                        <div class="alert alert-success mb-4">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input
                                id="email"
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="admin@example.com"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>

                            <div class="password-wrap">
                                <input
                                    id="password"
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    name="password"
                                    placeholder="Enter your password"
                                    required
                                >

                                <button type="button" class="toggle-password" onclick="togglePassword()">
                                    Show
                                </button>

                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" style="font-size: 13px; font-weight: 700; color: #5b7cfa; text-decoration: none;">
                                    Forgot?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-login-submit">
                            Login to Dashboard
                        </button>
                    </form>

                    <a href="{{ url('/') }}" class="back-home">
                        ← Back to Welcome Page
                    </a>

                    <div class="footer-note">
                        © {{ date('Y') }} AirBrush Admin Panel
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.querySelector('.toggle-password');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = 'Hide';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = 'Show';
            }
        }
    </script>
</body>
</html>