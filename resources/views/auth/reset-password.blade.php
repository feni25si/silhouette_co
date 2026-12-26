
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Silhouette & Co.</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #faf7f2;
            color: #39332f;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .reset-card {
            width: 100%;
            max-width: 450px;
            background: #fff;
            padding: 45px 40px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(57, 51, 47, 0.08);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            text-align: center;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #9b877d;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
        }

        .form-control {
            padding: 12px 14px;
            border: 1px solid #e5dcd5;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #d9b9b3;
            box-shadow: 0 0 0 0.2rem rgba(217, 185, 179, 0.2);
        }

        .btn-reset {
            width: 100%;
            padding: 13px;
            background: #d9b9b3;
            border: none;
            border-radius: 8px;
            color: #39332f;
            font-weight: 700;
            letter-spacing: 1px;
            margin-top: 12px;
        }

        .btn-reset:hover {
            background: #cba8a1;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #9b877d;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            color: #39332f;
        }
    </style>
</head>
<body>

    <div class="reset-card">

        <h1 class="brand">Silhouette & Co.</h1>

        <p class="subtitle">
            Buat password baru untuk akun kamu.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email akun"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Masukkan ulang password baru"
                    required
                >
            </div>

            <button type="submit" class="btn-reset">
                RESET PASSWORD
            </button>
        </form>

        <a href="{{ route('login') }}" class="back-link">
            ← Kembali ke Login
        </a>

    </div>

</body>
</html>
