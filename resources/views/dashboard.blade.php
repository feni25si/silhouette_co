
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Silhouette & Co.</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--dark);
        }

        .navbar {
            background: var(--cream);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 600;
            color: var(--dark);
        }

        .hero {
            min-height: 82vh;
            display: flex;
            align-items: center;
            padding: 70px 0;

            background-image:
                linear-gradient(
                    to right,
                    rgba(250, 247, 242, 0.92),
                    rgba(250, 247, 242, 0.35)
                ),
                url("{{ asset('img/dashboard/bgg.jpg') }}");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(42px, 6vw, 68px);
            line-height: 1.2;
        }

        .hero p {
            color: #756b65;
            font-size: 16px;
            line-height: 1.9;
            max-width: 500px;
        }

        /* Button Style */
        .btn-brand,
        .btn-outline-brand {
            padding: 13px 30px;
            border-radius: 6px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        /* Tombol Utama */
        .btn-brand {
            background: var(--pink);
            color: var(--dark);
            border: none;
        }

        .btn-brand:hover {
            background: var(--taupe);
            color: white;
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 8px 18px rgba(57, 51, 47, 0.18);
        }

        /* Tombol Outline */
        .btn-outline-brand {
            border: 1px solid var(--taupe);
            color: var(--dark);
            background: transparent;
        }

        .btn-outline-brand:hover {
            background: var(--taupe);
            color: white;
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 8px 18px rgba(57, 51, 47, 0.18);
        }

        /* Efek Klik */
        .btn-brand:active,
        .btn-outline-brand:active {
            transform: translateY(0) scale(0.97);
            box-shadow: none;
        }

        /* Efek Keyboard Focus */
        .btn-brand:focus-visible,
        .btn-outline-brand:focus-visible {
            outline: 2px solid var(--taupe);
            outline-offset: 3px;
        }

        .hero-image {
            width: 100%;
            height: 480px;
            object-fit: cover;
            border-radius: 180px 180px 12px 12px;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .hero-image:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(57, 51, 47, 0.12);
        }

        footer {
            background: var(--dark);
            color: white;
            padding: 25px 0;
            text-align: center;
        }

        @media (max-width: 768px) {
            .hero {
                text-align: center;
            }

            .hero p {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-image {
                height: 350px;
                margin-top: 35px;
            }
        }

        /* Mengurangi animasi jika pengguna memilih reduced motion */
        @media (prefers-reduced-motion: reduce) {
            .btn-brand,
            .btn-outline-brand,
            .hero-image {
                transition: none;
            }

            .btn-brand:hover,
            .btn-outline-brand:hover,
            .hero-image:hover {
                transform: none;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg border-bottom">
        <div class="container py-3">

            <a href="{{ route('dashboard') }}" class="navbar-brand brand">
                Silhouette & Co.
            </a>

            <div class="ms-auto d-flex gap-2">
                <a href="{{ route('login') }}"
                   class="btn btn-outline-brand">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="btn btn-brand">
                    Daftar
                </a>
            </div>

        </div>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-7">

                    <span class="text-uppercase small"
                        style="letter-spacing: 3px; color: #9b877d;">
                        Welcome to Silhouette & Co.
                    </span>

                    <h1 class="mt-3 mb-4">
                        Crafted with care,<br>
                        made for you.
                    </h1>

                    <p class="mb-4">
                        Temukan keindahan busana yang dibuat dengan penuh
                        perhatian terhadap detail. Kami hadir untuk membantu
                        mewujudkan pakaian yang sesuai dengan gaya dan
                        kepribadianmu.
                    </p>

                    <div class="d-flex flex-wrap gap-3">

                        <a href="{{ route('register') }}"
                        class="btn btn-brand">
                            Mulai Sekarang
                        </a>

                        <a href="{{ route('login') }}"
                        class="btn btn-outline-brand">
                            Sudah Punya Akun?
                        </a>

                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">

            <h4 class="brand text-white mb-2">
                Silhouette & Co.
            </h4>

            <p class="mb-1">
                Crafted with care, made for you.
            </p>

            <small>
                &copy; {{ date('Y') }} Silhouette & Co. All rights reserved.
            </small>

        </div>
    </footer>

</body>
</html>
