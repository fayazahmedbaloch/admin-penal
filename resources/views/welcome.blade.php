<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AirBrush Admin | Order Management System</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700,800" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(255, 120, 80, 0.25), transparent 32%),
                radial-gradient(circle at top right, rgba(70, 120, 255, 0.22), transparent 30%),
                linear-gradient(135deg, #0f172a 0%, #111827 48%, #1e1b4b 100%);
            color: #ffffff;
            overflow-x: hidden;
        }

        .page-wrapper {
            min-height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .glow {
            position: absolute;
            border-radius: 999px;
            filter: blur(60px);
            opacity: 0.55;
            z-index: 0;
        }

        .glow-one {
            width: 320px;
            height: 320px;
            background: #ff6b35;
            top: -110px;
            left: -80px;
        }

        .glow-two {
            width: 360px;
            height: 360px;
            background: #2563eb;
            right: -110px;
            top: 90px;
        }

        .glow-three {
            width: 260px;
            height: 260px;
            background: #a855f7;
            bottom: -90px;
            left: 40%;
        }

        .container {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .navbar {
            height: 86px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: linear-gradient(135deg, #ff7a18, #ff3d71, #5b7cfa);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 18px 45px rgba(255, 100, 70, 0.32);
            font-size: 22px;
            font-weight: 800;
        }

        .brand-text strong {
            display: block;
            font-size: 19px;
            letter-spacing: -0.03em;
        }

        .brand-text span {
            display: block;
            font-size: 12px;
            color: #cbd5e1;
            margin-top: 2px;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.25s ease;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .btn-login {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(18px);
        }

        .btn-login:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-2px);
        }

        .btn-primary {
            color: #111827;
            background: #ffffff;
            box-shadow: 0 18px 50px rgba(255, 255, 255, 0.16);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 60px rgba(255, 255, 255, 0.24);
        }

        .hero {
            padding: 72px 0 46px;
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            align-items: center;
            gap: 56px;
        }

        .badge {
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 14px;
            border-radius: 999px;
            color: #fed7aa;
            background: rgba(251, 146, 60, 0.12);
            border: 1px solid rgba(251, 146, 60, 0.28);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 22px;
        }

        .pulse {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #fb923c;
            box-shadow: 0 0 0 6px rgba(251, 146, 60, 0.12);
        }

        .hero h1 {
            font-size: clamp(42px, 6vw, 76px);
            line-height: 0.96;
            letter-spacing: -0.07em;
            margin-bottom: 24px;
        }

        .hero h1 span {
            display: block;
            background: linear-gradient(135deg, #fb923c 0%, #f43f5e 42%, #818cf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            max-width: 620px;
            font-size: 18px;
            line-height: 1.75;
            color: #cbd5e1;
            margin-bottom: 32px;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 36px;
        }

        .btn-large {
            padding: 15px 22px;
            border-radius: 16px;
            font-size: 15px;
        }

        .btn-outline {
            color: #ffffff;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }

        .btn-outline:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-2px);
        }

        .mini-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
            max-width: 610px;
        }

        .mini-card {
            padding: 18px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(16px);
        }

        .mini-card strong {
            display: block;
            font-size: 25px;
            margin-bottom: 4px;
        }

        .mini-card span {
            font-size: 13px;
            color: #cbd5e1;
        }

        .dashboard-preview {
            position: relative;
        }

        .preview-card {
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.92);
            color: #0f172a;
            padding: 22px;
            box-shadow: 0 30px 90px rgba(0, 0, 0, 0.35);
            border: 1px solid rgba(255, 255, 255, 0.35);
        }

        .preview-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .preview-title strong {
            display: block;
            font-size: 18px;
        }

        .preview-title span {
            font-size: 12px;
            color: #64748b;
        }

        .status-dot {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 11px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            color: #047857;
            background: #d1fae5;
        }

        .preview-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 18px;
        }

        .preview-stat {
            padding: 16px;
            border-radius: 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .preview-stat span {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .preview-stat strong {
            font-size: 26px;
        }

        .queue {
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        .queue-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            align-items: center;
            gap: 10px;
            padding: 14px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .queue-row:last-child {
            border-bottom: none;
        }

        .queue-head {
            background: #f8fafc;
            color: #475569;
            font-weight: 800;
            font-size: 12px;
        }

        .tag {
            padding: 7px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .tag-pending {
            color: #b45309;
            background: #fef3c7;
        }

        .tag-production {
            color: #1d4ed8;
            background: #dbeafe;
        }

        .tag-completed {
            color: #047857;
            background: #d1fae5;
        }

        .features {
            padding: 34px 0 70px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
        }

        .feature-card {
            min-height: 170px;
            padding: 22px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(18px);
        }

        .feature-icon {
            width: 44px;
            height: 44px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.12);
            margin-bottom: 16px;
            font-size: 21px;
        }

        .feature-card h3 {
            font-size: 17px;
            margin-bottom: 9px;
        }

        .feature-card p {
            font-size: 13px;
            line-height: 1.6;
            color: #cbd5e1;
        }

        .footer {
            padding: 24px 0;
            color: #94a3b8;
            font-size: 13px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        @media (max-width: 980px) {
            .hero {
                grid-template-columns: 1fr;
                padding-top: 44px;
            }

            .features {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 640px) {
            .container {
                width: min(100% - 24px, 1180px);
            }

            .navbar {
                height: auto;
                padding: 18px 0;
                align-items: flex-start;
                gap: 16px;
                flex-direction: column;
            }

            .nav-actions {
                width: 100%;
            }

            .nav-actions .btn {
                flex: 1;
            }

            .hero {
                padding-top: 28px;
                gap: 34px;
            }

            .hero p {
                font-size: 16px;
            }

            .mini-stats {
                grid-template-columns: 1fr;
            }

            .features {
                grid-template-columns: 1fr;
                padding-bottom: 40px;
            }

            .queue-row {
                grid-template-columns: 1fr;
            }

            .queue-head {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div class="glow glow-one"></div>
        <div class="glow glow-two"></div>
        <div class="glow glow-three"></div>

        <div class="container">
            <header class="navbar">
                <a href="{{ url('/') }}" class="brand">
                    <!-- <div class="brand-icon">AB</div> -->
                    <div class="brand-text">
                        <img src="{{ asset('logo.png') }}" alt="AirBrush Admin Logo" width="200px" height="80">
                    </div>
                </a>

                @if (Route::has('login'))
                    <nav class="nav-actions">
                        @auth
                            <a href="{{ url('/admin/dashboard') }}" class="btn btn-primary">
                                Open Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-login">
                                 Login
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-primary">
                                    Create Account
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <main class="hero">
                <section>
                    <div class="badge">
                        <span class="pulse"></span>
                        Production Ready Admin Panel
                    </div>

                    <h1>
                        Manage Custom
                        <span>AirBrush Orders</span>
                    </h1>

                    <p>
                        A professional admin portal for handling customer orders, production queue,
                        design samples, SMS updates, label printing, pickup tracking, and business reports
                        from one clean dashboard.
                    </p>

                    <div class="hero-actions">
                        @auth
                            <a href="{{ url('/admin/dashboard') }}" class="btn btn-primary btn-large">
                                Go to Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-large">
                                Login to Admin
                            </a>
                        @endauth

                        <a href="#features" class="btn btn-outline btn-large">
                            View Features
                        </a>
                    </div>

                    <div class="mini-stats">
                        <div class="mini-card">
                            <strong>24/7</strong>
                            <span>Order Tracking</span>
                        </div>
                        <div class="mini-card">
                            <strong>SMS</strong>
                            <span>Customer Updates</span>
                        </div>
                        <div class="mini-card">
                            <strong>Role</strong>
                            <span>Based Access</span>
                        </div>
                    </div>
                </section>

                <section class="dashboard-preview">
                    <div class="preview-card">
                        <div class="preview-header">
                            <div class="preview-title">
                                <strong>Today’s Production Queue</strong>
                                <span>Live overview for staff and managers</span>
                            </div>
                            <div class="status-dot">
                                ● Live
                            </div>
                        </div>

                        <div class="preview-stats">
                            <div class="preview-stat">
                                <span>Pending Orders</span>
                                <strong>12</strong>
                            </div>
                            <div class="preview-stat">
                                <span>In Production</span>
                                <strong>05</strong>
                            </div>
                            <div class="preview-stat">
                                <span>Completed</span>
                                <strong>08</strong>
                            </div>
                            <div class="preview-stat">
                                <span>Picked Up</span>
                                <strong>31</strong>
                            </div>
                        </div>

                        <div class="queue">
                            <div class="queue-row queue-head">
                                <div>Order #</div>
                                <div>Customer</div>
                                <div>Product</div>
                                <div>Status</div>
                            </div>

                            <div class="queue-row">
                                <div><strong>AB1001</strong></div>
                                <div>Maria</div>
                                <div>Hat</div>
                                <div><span class="tag tag-pending">Pending</span></div>
                            </div>

                            <div class="queue-row">
                                <div><strong>AB1002</strong></div>
                                <div>John</div>
                                <div>Hoodie</div>
                                <div><span class="tag tag-production">Production</span></div>
                            </div>

                            <div class="queue-row">
                                <div><strong>AB1003</strong></div>
                                <div>Alex</div>
                                <div>Sweatshirt</div>
                                <div><span class="tag tag-completed">Completed</span></div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>

            <section class="features" id="features">
                <div class="feature-card">
                    <div class="feature-icon">📦</div>
                    <h3>Order Management</h3>
                    <p>Create, view, filter, update, and track customer orders with complete production status history.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h3>Design Manager</h3>
                    <p>Upload seasonal designs, assign products, activate collections, and control gallery display order.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">💬</div>
                    <h3>SMS Automation</h3>
                    <p>Send order received, ready for pickup, and thank you messages automatically through SMS.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🏷️</div>
                    <h3>Label Printing</h3>
                    <p>Generate clean printable labels with order number, customer info, product, colors, and notes.</p>
                </div>
            </section>

            <footer class="footer">
                © {{ date('Y') }} AirBrush Admin Panel. Built for custom production workflow.
            </footer>
        </div>
    </div>
</body>
</html>