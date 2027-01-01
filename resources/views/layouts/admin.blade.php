
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin | Silhouette & Co.')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #faf7f2;
            --pink: #d9b9b3;
            --taupe: #9b877d;
            --dark: #39332f;
            --sidebar: #f2eae3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

        .admin-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .admin-sidebar {
            width: 260px;
            min-width: 260px;
            min-height: 100vh;
            background: var(--sidebar);
            border-right: 1px solid #e5d8d0;
            padding: 28px 18px;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }

        .admin-brand {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 600;
            color: var(--dark);
            text-decoration: none;
            display: block;
            text-align: center;
            margin-bottom: 5px;
        }

        .admin-subtitle {
            text-align: center;
            font-size: 11px;
            letter-spacing: 2px;
            color: var(--taupe);
            text-transform: uppercase;
        }

        .sidebar-divider {
            border-color: #d9c9c0;
            margin: 25px 0;
        }

        .sidebar-heading {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: var(--taupe);
            margin: 0 12px 12px;
            text-transform: uppercase;
        }

        .admin-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .admin-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            color: var(--dark);
            text-decoration: none;
            border-radius: 8px;
            font-size: 14px;
            transition: all .25s ease;
        }

        .admin-menu a i {
            font-size: 18px;
            width: 22px;
            text-align: center;
        }

        .admin-menu a:hover {
            background: #eadbd5;
            color: #86605b;
        }

        .admin-menu a.active {
            background: var(--pink);
            color: var(--dark);
            font-weight: 700;
        }

        .admin-menu a.disabled {
            opacity: .55;
            cursor: default;
        }

        .admin-menu a.disabled:hover {
            background: transparent;
            color: var(--dark);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 25px;
        }

        .admin-logout {
            width: 100%;
            border: none;
            background: transparent;
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            color: #9b5550;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            text-align: left;
        }

        .admin-logout:hover {
            background: #eadbd5;
        }

        /* MAIN CONTENT */
        .admin-main {
            flex: 1;
            min-width: 0;
        }

        .admin-topbar {
            min-height: 65px;
            padding: 0 30px;
            background: #fff;
            border-bottom: 1px solid #eee5df;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .admin-content {
            padding: 32px;
        }

        .admin-page-title {
            font-family: 'Playfair Display', serif;
            color: var(--dark);
        }

        .admin-user {
            font-size: 14px;
            color: var(--dark);
        }

        .admin-mobile-toggle {
            border: 1px solid #d9c9c0;
            background: var(--cream);
            color: var(--dark);
            border-radius: 7px;
            padding: 7px 12px;
        }

        @media (max-width: 991px) {
            .admin-wrapper {
                display: block;
            }

            .admin-sidebar {
                position: relative;
                width: 100%;
                min-width: 100%;
                min-height: auto;
                height: auto;
                border-right: none;
                border-bottom: 1px solid #e5d8d0;
            }

            .admin-content {
                padding: 22px 16px;
            }

            .admin-topbar {
                padding: 15px 18px;
            }
        }

        /* Sembunyikan scrollbar tanpa mematikan fungsi scroll */
        html,
        body,
        * {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        html::-webkit-scrollbar,
        body::-webkit-scrollbar,
        *::-webkit-scrollbar {
            display: none;
            width: 0;
            height: 0;
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar collapse d-lg-flex flex-column" id="adminSidebar">

        <div>
            <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                Silhouette & Co.
            </a>

            <div class="admin-subtitle">Administration Panel</div>

            <hr class="sidebar-divider">

            <p class="sidebar-heading">Menu Utama</p>

            <nav class="admin-menu">

                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i>
                    Dashboard
                </a>

                <a href="{{ route('admin.orders.index') }}"
                class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <i class="bi bi-bag-check"></i>
                    <span>Pesanan</span>
                </a>

                <a href="#"
                   class="disabled">
                    <i class="bi bi-credit-card"></i>
                    Pembayaran
                    <small class="ms-auto">Segera</small>
                </a>

                <a href="#"
                   class="disabled">
                    <i class="bi bi-calendar-check"></i>
                    Booking
                    <small class="ms-auto">Segera</small>
                </a>

                <a href="{{ route('admin.catalogs.index') }}"
                   class="{{ request()->routeIs('admin.catalogs.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i>
                    Katalog
                </a>

                <a href="#"
                   class="disabled">
                    <i class="bi bi-newspaper"></i>
                    Artikel
                    <small class="ms-auto">Segera</small>
                </a>

            </nav>
        </div>

        <div class="sidebar-bottom">
            <hr class="sidebar-divider">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="admin-logout">
                    <i class="bi bi-box-arrow-left"></i>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    <!-- MAIN -->
    <div class="admin-main">

        <header class="admin-topbar">

            <div class="d-flex align-items-center gap-3">
                <button class="admin-mobile-toggle d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#adminSidebar"
                        aria-controls="adminSidebar"
                        aria-expanded="false">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <span class="fw-semibold">Admin Panel</span>
            </div>

            <div class="admin-user">
                <i class="bi bi-person-circle me-2"></i>
                {{ auth()->user()->name }}
            </div>

        </header>

        <main class="admin-content">
            @yield('content')
        </main>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
