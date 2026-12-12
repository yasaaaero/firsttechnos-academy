<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1238a8, #79c5f2);
            display: grid;
            place-items: center;
        }

        .login-card {
            width: min(430px, 92vw);
            border: 0;
            border-radius: 18px;
            box-shadow: 0 20px 55px #001c5540;
        }
        
    </style>
</head>

<body>
    <div class="card login-card">
        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <img
                    src="{{ asset('images/logo-fta.png') }}"
                    style="max-width: 210px"
                    alt="FirstTechnos Academy"
                >

                <h4 class="mt-4 fw-bold">Administrator Login</h4>

                <p class="text-secondary">
                    Masuk untuk mengelola website
                </p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>

                    <input
                        type="password"
                        name="password"
                        class="form-control"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>
            </form>

            <p class="text-center text-muted small mt-3">
                Email: admin@firsttechnos.test || AdminFTA!2026
            </p>

            <a href="{{ url('/') }}" class="d-block text-center mt-3">
                Kembali ke website
            </a>

        </div>
    </div>
</body>
</html>