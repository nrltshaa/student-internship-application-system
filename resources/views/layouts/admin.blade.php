<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Review') | Internship Application</title>

    @vite(['resources/css/app.css'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f2e7;
            color: #29483b;
            font-family: Arial, sans-serif;
        }

        .admin-container {
            width: 92%;
            max-width: 1440px;
            margin: auto;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 26px 0;
            gap: 20px;
        }

        .brand, .header-right {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            background: #29483b;
            color: white;
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 26px;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 600;
        }

        .brand-subtitle {
            font-size: 10px;
            letter-spacing: 3px;
            color: #849087;
        }

        .portal-label {
            color: #168573;
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .admin-role {
            background: #edf2ed;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
        }

        .logout-button {
            background: #fffefa;
            border: 1px solid #e5e5df;
            border-radius: 9px;
            padding: 10px 16px;
            cursor: pointer;
            font-size: 13px;
        }

        .admin-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #29483b;
            border-radius: 30px;
            padding: 14px;
            margin: 22px 0 30px;
            gap: 24px;
        }

        .banner-content {
            padding: 24px;
            flex: 1;
        }

        .banner-label {
            font-size: 10px;
            letter-spacing: 2px;
            color: #d8e5d8;
            text-transform: uppercase;
        }

        .banner-content h1 {
            font-size: clamp(28px, 3vw, 44px);
            font-weight: 600;
            color: #fff;
            margin: 16px 0;
            letter-spacing: -1px;
        }

        .banner-content h1 span {
            color: #efbb96;
        }

        .banner-content p {
            color: #d2dfd7;
            font-size: 14px;
            line-height: 1.6;
        }

        .banner-image {
            width: 32%;
            height: 190px;
            object-fit: cover;
            border-radius: 20px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-heading h2 {
            font-size: 21px;
            font-weight: 600;
        }

        .muted {
            font-size: 12px;
            color: #849087;
        }

        .count-badge {
            background: #f8e9dd;
            color: #a16b49;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 12px;
            margin-left: 8px;
        }

        .filter-bar {
            display: grid;
            grid-template-columns: 2.5fr 1fr 1fr auto;
            gap: 14px;
            background: #fffefa;
            border: 1px solid #e7e7df;
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 18px;
        }

        .filter-bar input,
        .filter-bar select {
            width: 100%;
            background: white;
            border: 1px solid #dedfd9;
            border-radius: 8px;
            padding: 12px 14px;
            color: #29483b;
            font-size: 13px;
            outline: none;
        }

        .filter-bar input:focus,
        .filter-bar select:focus {
            border-color: #568c76;
        }

        .reset-button {
            display: grid;
            place-items: center;
            padding: 10px 18px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            color: #29483b;
        }

        .review-grid {
            display: grid;
            grid-template-columns: minmax(0, 3fr) minmax(0, 1fr);
            gap: 24px;
            align-items: start;
        }

        .application-card {
            background: #fffefa;
            border: 1px solid #e1e4dc;
            border-radius: 24px;
            padding: 26px;
            margin-bottom: 18px;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding-bottom: 22px;
            border-bottom: 1px solid #e3e6df;
        }

        .company-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .company-logo {
            width: 54px;
            height: 54px;
            flex-shrink: 0;
            background: #fbece0;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 14px;
            font-weight: bold;
        }

        .small-label {
            font-size: 10px;
            letter-spacing: 1px;
            font-weight: 600;
            color: #218675;
        }

        .company-name {
            font-size: 21px;
            font-weight: 600;
            margin-top: 6px;
            overflow-wrap: anywhere;
        }

        .status-badge {
            font-size: 12px;
            padding: 8px 12px;
            border-radius: 20px;
            white-space: nowrap;
        }

        .pending {
            background: #fcf0df;
            color: #9a622e;
        }

        .approved {
            background: #e2f2e9;
            color: #198265;
        }

        .rejected {
            background: #fcebe6;
            color: #b4564c;
        }

        .application-details {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin: 22px 0;
        }

        .detail-label {
            font-size: 12px;
            color: #849087;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .remarks {
            background: #edf2f0;
            border-radius: 9px;
            padding: 18px;
            font-size: 13px;
            line-height: 1.7;
            overflow-wrap: anywhere;
            white-space: pre-wrap;
        }

        .remarks strong {
            display: block;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #e3e6df;
        }

        .card-footer strong {
            font-size: 13px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .approve-button, .back-button {
            display: inline-block;
            background: #29483b;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 13px 22px;
            cursor: pointer;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .reject-button {
            background: #fcf0eb;
            color: #ad5147;
            border: 1px solid #ebd5cc;
            border-radius: 9px;
            padding: 13px 22px;
            cursor: pointer;
            font-size: 13px;
        }

        .approve-button:hover, .back-button:hover {
            background: #17392c;
        }

        .reject-button:hover {
            background: #f6ddd5;
        }

        .advice-panel {
            background: #eaf1ee;
            border-radius: 24px;
            padding: 30px;
            min-height: 340px;
        }

        .advice-panel h2 {
            font-family: Georgia, serif;
            font-size: 30px;
            font-style: italic;
            line-height: 1.15;
            margin: 24px 0;
        }

        .peach-line {
            width: 38px;
            height: 3px;
            background: #efbb96;
            margin: 22px 0;
        }

        .advice-panel h3 {
            font-size: 14px;
            font-weight: 600;
        }

        .advice-panel p {
            color: #7c8b82;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 10px;
        }

        .empty-state {
            background: #fffefa;
            border: 1px solid #e1e4dc;
            border-radius: 24px;
            padding: 60px 24px;
            text-align: center;
        }

        .empty-state h2 {
            font-size: 22px;
            margin-bottom: 12px;
        }

        .admin-footer {
            display: flex;
            justify-content: space-between;
            border-top: 1px solid #e5e4da;
            padding: 24px 0;
            margin-top: 50px;
            color: #8c9389;
            font-size: 11px;
        }

        main {
            flex: 1;
        }

        @media (max-width: 850px) {
            .review-grid {
                grid-template-columns: 1fr;
            }

            .filter-bar {
                grid-template-columns: 1fr 1fr;
            }

            .application-details {
                grid-template-columns: 1fr 1fr;
            }

            .portal-label {
                display: none;
            }

            .banner-image {
                width: 35%;
                height: 160px;
            }
        }

        @media (max-width: 550px) {
            .admin-banner {
                flex-direction: column;
                align-items: stretch;
            }

            .banner-image {
                width: 100%;
            }

            .admin-role {
                display: none;
            }

            .filter-bar {
                grid-template-columns: 1fr;
            }

            .card-footer {
                flex-direction: column;
                align-items: flex-start;
            }

            .application-card {
                padding: 18px;
            }

            .company-name {
                font-size: 17px;
            }

            .admin-footer {
                flex-direction: column;
                gap: 10px;
            }
        }
        /* Admin Navigation */
        .admin-nav {
            display: flex;
            gap: 30px;
            border-bottom: 1px solid #dedfd6;
            margin-bottom: 10px;
            overflow-x: auto;
        }

        .admin-nav a {
            padding: 14px 5px;
            color: #849087;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            white-space: nowrap;
            border-bottom: 3px solid transparent;
            transition: 0.2s;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            color: #29483b;
        }

        .admin-nav a.active {
            font-weight: 700;
            border-bottom-color: #29483b;
        }

    </style>
</head>

<body>
    <div class="admin-container">

        <header class="admin-header">
            <div class="brand">
                <div class="brand-logo">◇</div>

                <div>
                    <div class="brand-name">
                        Internship Application
                    </div>

                    <div class="brand-subtitle">
                        SYSTEM
                    </div>
                </div>
            </div>

            <div class="header-right">
                <span class="portal-label">
                    ● ADMINISTRATOR PORTAL
                </span>

                <span class="admin-role">
                    ♧ Administrator
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="logout-button">
                        ↪ Logout
                    </button>
                </form>
            </div>
        </header>

        <nav class="admin-nav" aria-label="Admin navigation">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Pending Applications
            </a>

            <a href="{{ route('admin.all') }}"
               class="{{ request()->routeIs('admin.all', 'admin.approved', 'admin.rejected') ? 'active' : '' }}">
                All Applications
            </a>
        </nav>


        <main>
            @unless(request()->routeIs('admin.all'))
            <section class="admin-banner">
                <div class="banner-content">
                    <div class="banner-label">
                        @yield('banner-label', '— ADMIN REVIEW')
                    </div>

                    <h1>
                        @yield('banner-title')<span>.</span>
                    </h1>

                    <p>@yield('banner-description')</p>
                </div>

                <img
                    src="{{ asset('images/internpic.png') }}"
                    alt="Internship students"
                    class="banner-image"
                >
            </section>
            @endunless

            @yield('content')
        </main>

        <footer class="admin-footer">
            <span>
                © {{ date('Y') }} Internship Application System
            </span>

            <span>
                LEARN. CONNECT. GROW. &nbsp; 🟠 🟣
            </span>
        </footer>

    </div>

    @yield('scripts')
</body>
</html>
