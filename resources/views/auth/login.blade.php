
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Silhouette & Co.</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: #faf7f2;
            font-family: 'DM Sans', sans-serif;
            color: #39332f;
        }

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .login-card {
            background: white;
            width: 100%;
            max-width: 450px;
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

        .btn-login {
            background: #d9b9b3;
            color: #39332f;
            border: none;
            padding: 13px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            background: #cba8a1;
            color: #39332f;
        }

        .register-link {
            color: #9b7770;
            text-decoration: none;
            font-weight: 600;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        .forgot-link {
            color: #9b7770;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: #80645e;
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 30px 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">
    <div class="login-card">

        <div class="text-center mb-4">
            <div class="brand">Silhouette & Co.</div>

            <h3 class="mt-3" style="font-family: 'Playfair Display', serif;">
                Welcome Back
            </h3>

            <p class="text-muted small">
                Sign in to continue your journey with us.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('login.authenticate') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="nama@email.com"
                    required
                    autofocus
                >
            </div>

            <div class="mb-2">
                <label class="form-label">Password</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="text-end mb-4">
                <a href="{{ route('password.reset') }}" class="forgot-link">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-login w-100">
                SIGN IN
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">
                Don't have an account?
                <a href="{{ route('register') }}" class="register-link">
                    Create Account
                </a>
            </small>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('dashboard') }}" class="text-muted small text-decoration-none">
                ← Back to Dashboard
            </a>
        </div>

    </div>
</div>

</body>
</html>
