
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'كوكب الشرق') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --cream: #f6f0e7;
            --cream-dark: #e9dfd1;
            --brown: #3b2a22;
            --brown-light: #6d5749;
            --gold: #b88a4a;
            --gold-light: #d8b77a;
            --white: #fffdf9;
            --border: #e7ddd0;
            --danger: #a84b45;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--cream);
            color: var(--brown);
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
        }

        .admin-layout {
            min-height: 100vh;
        }

        /* ================= SIDEBAR ================= */

        .sidebar {
            width: 265px;
            height: 100vh;

            background: var(--brown);
            color: white;

            padding: 28px 18px;

            position: fixed;
            right: 0;
            top: 0;
            bottom: 0;

            z-index: 1000;

            display: flex;
            flex-direction: column;

            overflow-y: auto;
            overflow-x: hidden;

            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.2) transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.2);
            border-radius: 10px;
        }

        /* ================= BRAND ================= */

        .brand {
            padding: 5px 12px 30px;
            text-align: center;

            border-bottom: 1px solid rgba(255,255,255,.12);

            margin-bottom: 20px;

            flex-shrink: 0;
        }

        .brand-name {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .brand-subtitle {
            color: var(--gold-light);
            font-size: 12px;
            margin-top: 5px;
        }

        /* ================= NAV TITLES ================= */

        .nav-title {
            font-size: 11px;
            color: #bcaea3;
            margin: 8px 12px 10px;
        }

        /* ================= NAVIGATION ================= */

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link {
            display: flex;
            align-items: center;

            gap: 12px;

            padding: 12px 14px;

            border-radius: 10px;

            color: #eee6df;
            text-decoration: none;

            font-size: 14px;

            transition: .2s ease;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: white;
        }

        .nav-link.active {
            background: var(--gold);
            color: white;

            box-shadow: 0 5px 15px rgba(0,0,0,.15);
        }

        .nav-icon {
            width: 22px;
            min-width: 22px;

            text-align: center;

            font-size: 17px;
        }

        /* ================= SIDEBAR BOTTOM ================= */

        .sidebar-bottom {
            margin-top: auto;

            padding-top: 20px;

            border-top: 1px solid rgba(255,255,255,.12);
        }

        .logout-button {
            width: 100%;

            border: 0;
            background: transparent;

            color: #eee6df;

            display: flex;
            align-items: center;

            gap: 12px;

            padding: 12px 14px;

            border-radius: 10px;

            cursor: pointer;

            font-size: 14px;
            font-family: inherit;

            transition: .2s ease;
        }

        .logout-button:hover {
            background: rgba(168,75,69,.25);
            color: white;
        }

        /* ================= MAIN ================= */

        .main-content {
            width: calc(100% - 265px);

            margin-right: 265px;

            min-height: 100vh;
        }

        /* ================= TOPBAR ================= */

        .topbar {
            height: 76px;

            background: rgba(255,253,249,.95);

            border-bottom: 1px solid var(--border);

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 0 35px;

            position: sticky;
            top: 0;

            z-index: 500;
        }

        .page-title {
            font-size: 21px;
            font-weight: 700;
        }

        .admin-info {
            display: flex;
            align-items: center;

            gap: 12px;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;

            border-radius: 50%;

            background: var(--gold);
            color: white;

            display: flex;
            align-items: center;
            justify-content: center;

            font-weight: bold;
        }

        .admin-name {
            font-size: 14px;
            font-weight: 700;
        }

        .admin-role {
            font-size: 11px;
            color: var(--brown-light);

            margin-top: 2px;
        }

        /* ================= CONTENT ================= */

        .content-area {
            padding: 32px 35px;
        }

        /* ================= CARDS ================= */

        .stats-grid {
            display: grid;

            grid-template-columns: repeat(4, 1fr);

            gap: 18px;

            margin-bottom: 25px;
        }

        .stat-card {
            background: var(--white);

            border: 1px solid var(--border);

            border-radius: 16px;

            padding: 22px;

            box-shadow: 0 5px 18px rgba(59,42,34,.05);
        }

        .stat-label {
            color: var(--brown-light);

            font-size: 13px;

            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
        }

        .stat-description {
            margin-top: 8px;

            color: #918278;

            font-size: 11px;
        }

        /* ================= DASHBOARD ================= */

        .dashboard-grid {
            display: grid;

            grid-template-columns: 2fr 1fr;

            gap: 22px;
        }

        .dashboard-card {
            background: var(--white);

            border: 1px solid var(--border);

            border-radius: 16px;

            padding: 22px;

            box-shadow: 0 5px 18px rgba(59,42,34,.05);
        }

        .card-header {
            display: flex;

            justify-content: space-between;
            align-items: center;

            margin-bottom: 20px;
        }

        .card-title {
            font-size: 17px;
            font-weight: 800;
        }

        .card-subtitle {
            font-size: 11px;

            color: #918278;

            margin-top: 4px;
        }

        /* ================= CHART ================= */

        .chart-placeholder {
            height: 280px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 12px;

            background: var(--cream);

            border: 1px dashed var(--border);

            color: var(--brown-light);
        }

        /* ================= TABLET ================= */

        @media (max-width: 1100px) {

            .sidebar {
                width: 225px;
            }

            .main-content {
                width: calc(100% - 225px);

                margin-right: 225px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        /* ================= MOBILE ================= */

        @media (max-width: 750px) {

            .admin-layout {
                display: block;
            }

            .sidebar {
                position: relative;

                width: 100%;

                height: auto;
                min-height: auto;

                right: auto;
                top: auto;
                bottom: auto;

                overflow: visible;
            }

            .main-content {
                width: 100%;

                margin-right: 0;
            }

            .topbar {
                position: relative;

                padding: 0 18px;
            }

            .content-area {
                padding: 20px 18px;
            }

            .stats-grid,
            .dashboard-grid {
                grid-template-columns: 1fr;
            }

        }

        /* ================= SMALL MOBILE ================= */

        @media (max-width: 480px) {

            .sidebar {
                padding: 22px 14px;
            }

            .brand {
                padding: 5px 10px 22px;
            }

            .brand-name {
                font-size: 22px;
            }

            .nav-link {
                padding: 11px 12px;
                gap: 10px;
            }

            .topbar {
                min-height: 76px;
                height: auto;

                padding: 14px 15px;

                gap: 12px;

                flex-wrap: wrap;
            }

            .page-title {
                font-size: 18px;
            }

            .admin-info {
                gap: 9px;
            }

            .admin-avatar {
                width: 36px;
                height: 36px;
            }

            .admin-name {
                font-size: 13px;
            }

            .content-area {
                padding: 16px 12px;
            }

            .stat-card,
            .dashboard-card {
                padding: 17px;
            }

            .stat-value {
                font-size: 22px;
            }

            .card-header {
                gap: 10px;
                flex-wrap: wrap;
            }

            .chart-placeholder {
                height: 220px;
            }

        }

        /* ================= EXTRA SMALL MOBILE ================= */

        @media (max-width: 360px) {

            .topbar {
                padding: 12px;
            }

            .page-title {
                font-size: 16px;
            }

            .content-area {
                padding: 12px 9px;
            }

            .stat-card,
            .dashboard-card {
                padding: 14px;
            }

            .brand-name {
                font-size: 20px;
            }

            .nav-link {
                font-size: 13px;
            }

        }

    </style>
</head>

<body>

<div class="admin-layout">

    {{-- ================= SIDEBAR ================= --}}

    <aside class="sidebar">

        {{-- ================= BRAND ================= --}}

        <div class="brand">

            <div class="brand-name">
                كوكب الشرق
            </div>

            <div class="brand-subtitle">
                نظام إدارة الكافيه
            </div>

        </div>


        {{-- ================= الرئيسية ================= --}}

        <div class="nav-title">
            الرئيسية
        </div>

        <nav class="sidebar-nav">

            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <span class="nav-icon">
                    ⌂
                </span>

                <span>
                    لوحة التحكم
                </span>

            </a>

        </nav>


        {{-- ================= الإدارة ================= --}}

        <div class="nav-title" style="margin-top: 25px;">
            الإدارة
        </div>

        <nav class="sidebar-nav">

            {{-- الطلبات --}}

            <a href="{{ route('admin.orders.index') }}"
               class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">

                <span class="nav-icon">
                    🛒
                </span>

                <span>
                    الطلبات
                </span>

            </a>


            {{-- المنتجات --}}

            <a href="{{ route('admin.products.index') }}"
               class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">

                <span class="nav-icon">
                    ☕
                </span>

                <span>
                    المنتجات
                </span>

            </a>


            {{-- التصنيفات --}}

            <a href="{{ route('admin.categories.index') }}"
               class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">

                <span class="nav-icon">
                    ▦
                </span>

                <span>
                    التصنيفات
                </span>

            </a>


            {{-- الطاولات --}}

            <a href="{{ route('admin.tables.index') }}"
               class="nav-link {{ request()->routeIs('admin.tables.*') ? 'active' : '' }}">

                <span class="nav-icon">
                    ▥
                </span>

                <span>
                    الطاولات
                </span>

            </a>

        </nav>


        {{-- ================= الحسابات ================= --}}

        <div class="nav-title" style="margin-top: 25px;">
            الحسابات
        </div>

        <nav class="sidebar-nav">

            {{-- المخزون --}}

            <a href="{{ route('admin.ingredients.index') }}"
               class="nav-link {{ request()->routeIs('admin.ingredients.*') ? 'active' : '' }}">

                <span class="nav-icon">
                    📦
                </span>

                <span>
                    المخزون
                </span>

            </a>


            {{-- المصروفات --}}

            <a href="{{ route('admin.expenses.index') }}"
               class="nav-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">

                <span class="nav-icon">
                    💰
                </span>

                <span>
                    المصروفات
                </span>

            </a>


            {{-- الخزينة --}}

            <a href="{{ route('admin.cashier') }}"
               class="nav-link {{ request()->routeIs('admin.cashier') ? 'active' : '' }}">

                <span class="nav-icon">
                    🧾
                </span>

                <span>
                    الخزينة
                </span>

            </a>


            {{-- التقارير --}}

            <a href="{{ route('admin.reports') }}"
               class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">

                <span class="nav-icon">
                    📊
                </span>

                <span>
                    التقارير
                </span>

            </a>

        </nav>


        {{-- ================= تسجيل الخروج ================= --}}

        <div class="sidebar-bottom">

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit" class="logout-button">

                    <span class="nav-icon">
                        ↪
                    </span>

                    <span>
                        تسجيل الخروج
                    </span>

                </button>

            </form>

        </div>

    </aside>


    {{-- ================= MAIN ================= --}}

    <main class="main-content">

        {{-- ================= TOPBAR ================= --}}

        <header class="topbar">

            <div class="page-title">

                @yield('page-title', 'لوحة التحكم')

            </div>


            <div class="admin-info">

                <div>

                    <div class="admin-name">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="admin-role">
                        مدير النظام
                    </div>

                </div>


                <div class="admin-avatar">

                    {{ mb_substr(auth()->user()->name, 0, 1) }}

                </div>

            </div>

        </header>


        {{-- ================= CONTENT ================= --}}

        <section class="content-area">

            @yield('content')

        </section>

    </main>

</div>

</body>
</html>
