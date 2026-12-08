
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Silhouette & Co.</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #faf7f2;
            font-family: 'DM Sans', sans-serif;
            color: #39332f;
        }

        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
        }

        .register-card {
            background: white;
            width: 100%;
            max-width: 550px;
            padding: 45px;
            border-radius: 18px;
            box-shadow: 0 10px 40px rgba(57, 51, 47, 0.07);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            color: #9b877d;
            font-size: 30px;
        }

        .form-label {
            font-weight: 500;
            font-size: 14px;
        }

        .form-control {
            padding: 12px 14px;
            border: 1px solid #e7ded8;
            border-radius: 8px;
        }

        .form-control:focus {
            border-color: #d9b9b3;
            box-shadow: 0 0 0 3px rgba(217, 185, 179, .18);
        }

        .btn-register {
            background: #d9b9b3;
            color: #39332f;
            border: none;
            padding: 13px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .btn-register:hover {
            background: #cba8a1;
            color: #39332f;
        }

        .login-link {
            color: #9b7770;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .register-card {
                padding: 28px 22px;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">
    <div class="register-card">

        <div class="text-center mb-4">
            <div class="brand">Silhouette & Co.</div>
            <h3 class="mt-3" style="font-family: 'Playfair Display', serif;">
                Create Your Account
            </h3>
            <p class="text-muted small">
                Join us and make something beautiful.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor HP / WhatsApp</label>
                <input type="tel" name="phone"
                    class="form-control"
                    value="{{ old('phone') }}"
                    placeholder="08xxxxxxxxxx"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="address"
                    class="form-control"
                    rows="3"
                    placeholder="Jalan, nomor rumah, kelurahan, kecamatan, kota, kode pos"
                    required>{{ old('address') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    required>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password"
                    required>
            </div>

            <button type="submit" class="btn btn-register w-100">
                CREATE ACCOUNT
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">
                Already have an account?
                <a href="{{ route('login') }}" class="login-link">
                    Sign In
                </a>
            </small>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('dashboard') }}" class="text-muted small text-decoration-none">← Back to Dashboard</a>
        </div>

    </div>
</div>

</body>
</html>
