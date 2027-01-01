<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Silhouette & Co.')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #faf7f2;
            --pink: #d9b9b3;
            --taupe: #9b877d;
            --dark: #39332f;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            font-weight: 600;
            color: var(--dark);
        }

        .navbar {
            background: var(--cream);
        }

        .navbar .nav-link {
            color: var(--dark);
            margin: 0 8px;
            transition: color .3s ease;
        }

        .navbar .nav-link:hover {
            color: var(--taupe);
        }

        .navbar-icon {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 21px;
            text-decoration: none;
            border-radius: 50%;
            transition: all .3s ease;
        }

        .navbar-icon:hover {
            background: #eadbd5;
            color: #86605b;
            transform: translateY(-2px);
        }

        .navbar-notification {
            position: relative;
        }

        .notification-count {
            position: absolute;
            top: 0;
            right: 0;
            min-width: 18px;
            height: 18px;
            padding: 0 4px;
            background: #c77d78;
            color: white;
            border-radius: 50%;
            font-size: 10px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .navbar-icon:focus-visible {
            outline: 2px solid var(--taupe);
            outline-offset: 3px;
        }

        /* Navbar halaman aktif */
        .navbar .nav-link.active {
            color: #9b8178 !important;
            font-weight: 700;
            position: relative;
        }

        .navbar .nav-link.active::after {
            content: "";
            position: absolute;
            bottom: 2px;
            left: 8px;
            right: 8px;
            height: 2px;
            background: #d9b9b3;
            border-radius: 5px;
        }

        @media (max-width: 991px) {
            .navbar .nav-link.active::after {
                left: 8px;
                right: auto;
                width: 35px;
            }
        }

        .btn-outline-login {
            background: transparent;
            color: var(--dark);
            border: 1px solid var(--taupe);
            padding: 11px 28px;
            border-radius: 6px;
        }

        .btn-outline-login:hover {
            background: var(--taupe);
            color: white;
            border-color: var(--taupe);
        }

        .btn-brand {
            background: var(--pink);
            color: var(--dark);
            border: none;
            padding: 11px 24px;
        }

        .btn-brand:hover {
            background: var(--taupe);
            color: white;
        }

        footer {
            background: var(--dark);
            color: white;
            padding: 30px 0;
        }

        @media (max-width: 991px) {
            .navbar-icons {
                margin-top: 12px;
                padding-top: 12px;
                border-top: 1px solid #e8ddd7;
            }
        }

        .btn,
        button {
            transition: all 0.3s ease !important;
        }

        .btn:hover,
        button:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 6px 15px rgba(57, 51, 47, 0.15);
        }

        .btn:active,
        button:active {
            transform: translateY(0) scale(0.97);
            box-shadow: none;
        }
    </style>

    @stack('styles')
</head>

<body class="d-flex flex-column min-vh-100">

    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top border-bottom">
        <div class="container py-2">

            <!-- Brand -->
            <a class="navbar-brand brand-name"
            href="{{ request()->routeIs('dashboard') ? route('dashboard') : (auth()->check() ? route('home') : route('dashboard')) }}">
                Silhouette & Co.
            </a>

            <!-- Toggle Mobile -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent"
                aria-controls="navbarContent"
                aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto align-items-lg-center">

                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home', 'dashboard') ? 'active' : '' }}"
                        href="{{ request()->routeIs('dashboard') ? route('dashboard') : (auth()->check() ? route('home') : route('dashboard')) }}">
                            Home
                        </a>
                    </li>

                    <!-- Katalog -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}"
                        href="{{ route('catalog.index') }}">
                            Katalog
                        </a>
                    </li>

                    <!-- Menu Customer -->
                    @if(auth()->check() && !request()->routeIs('dashboard'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('customer.ukuran.*') ? 'active' : '' }}"
                            href="{{ route('customer.ukuran.index') }}">
                                Ukuran Saya
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}"
                            href="{{ route('customer.orders.index') }}">
                                Pesanan Saya
                            </a>
                        </li>
                    @endif

                    <!-- Artikel -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('artikel.*') ? 'active' : '' }}"
                        href="{{ route('artikel.index') }}">
                            Artikel
                        </a>
                    </li>

                    <!-- Tentang Kami -->
                    <li class="nav-item">
                        <a class="nav-link"
                        href="{{ request()->routeIs('dashboard') ? '#tentang-kami' : route('dashboard') . '#tentang-kami' }}">
                            Tentang Kami
                        </a>
                    </li>

                    <!-- Menu Guest -->
                    @if(!auth()->check() || request()->routeIs('dashboard'))
                        <li class="nav-item ms-lg-3">
                            <a href="{{ route('login') }}" class="btn btn-outline-login">
                                Login
                            </a>
                        </li>

                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('register') }}" class="btn btn-brand">
                                Daftar
                            </a>
                        </li>
                    @endif

                    <!-- Menu Customer -->
                    @if(auth()->check() && !request()->routeIs('dashboard'))
                        <li class="nav-item navbar-icons ms-lg-3 d-flex align-items-center gap-2">

                            <!-- Notifikasi -->
                            <a href="{{ route('customer.notifications.index') }}"
                            class="navbar-icon navbar-notification"
                            aria-label="Notifikasi"
                            title="Notifikasi">

                                <i class="bi bi-bell"></i>

                                @php
                                    $unreadCount = auth()->user()->unreadNotifications()->count();
                                @endphp

                                @if($unreadCount > 0)
                                    <span class="notification-count">
                                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                                    </span>
                                @endif
                            </a>

                            <!-- Keranjang -->
                            <a href="{{ route('cart.index') }}"
                            class="navbar-icon"
                            aria-label="Keranjang Belanja"
                            title="Keranjang Belanja">
                                <i class="bi bi-bag"></i>
                            </a>

                            <!-- Profil -->
                            <a href="{{ route('customer.profile') }}"
                            class="navbar-icon"
                            aria-label="Profil Saya"
                            title="Profil Saya">
                                <i class="bi bi-person-circle"></i>
                            </a>

                        </li>
                    @endif

                </ul>
            </div>
        </div>
    </nav>


    <!-- Konten Halaman -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-auto">
        <div class="container text-center">

            <h4 class="brand-name text-white">
                Silhouette & Co.
            </h4>

            <p class="mb-0">
                Crafted with care, made for you.
            </p>

            <small>
                &copy; {{ date('Y') }} Silhouette & Co. All rights reserved.
            </small>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')


    <!-- FLOATING WHATSAPP BUTTON -->
    <a href="https://wa.me/6283168248624?text=Halo%20Silhouette%20%26%20Co.%2C%20saya%20ingin%20bertanya%20mengenai%20layanan%20Anda."
    class="floating-whatsapp"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Hubungi Silhouette & Co. melalui WhatsApp"
    title="Hubungi kami melalui WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <style>
        .floating-whatsapp {
            position: fixed;
            right: 25px;
            bottom: 25px;
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #25D366;
            color: #fff;
            font-size: 32px;
            border-radius: 50%;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            transition: all 0.3s ease;
        }

        .floating-whatsapp:hover {
            background: #1ebe5d;
            color: #fff;
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
        }

        @media (max-width: 576px) {
            .floating-whatsapp {
                width: 52px;
                height: 52px;
                right: 18px;
                bottom: 18px;
                font-size: 29px;
            }
        }
    </style>
    </body>
    </html>

</body>
</html>