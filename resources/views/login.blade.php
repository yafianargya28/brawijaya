
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Login - Brawijaya Hospital</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-image:
                url("{{ asset('images/background.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
        }

        .login-card {
            width: 400px;
            border: none;
            border-radius: 15px;
            background-color: #ffffff;
        }

        .login-title {
            color: #7028a5;
            font-weight: 700;
        }

        .form-control {
            border-radius: 8px;
            padding: 11px;
        }

        .form-control:focus {
            border-color: #7028a5;
            box-shadow: 0 0 0 0.2rem rgba(112, 40, 165, 0.15);
        }

        .form-label {
            font-weight: 600;
            color: #333333;
        }

        .btn-login {
            background-color: #7028a5;
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #541b80;
            color: white;
        }

        .login-subtitle {
            color: #777777;
            font-size: 14px;
        }
    </style>
</head>

<body>

    <div class="container vh-100 d-flex justify-content-center align-items-center">

        <div class="card login-card shadow-lg p-4">

            <h3 class="text-center login-title mb-2">
                Brawijaya Hospital
            </h3>

            <p class="text-center login-subtitle mb-4">
                Silakan login untuk melanjutkan
            </p>

            <div class="card-body">

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.action') }}" method="post">
                    @csrf

                    <div class="form-group mb-3">
                        <label for="email" class="form-label">Email</label>

                        <input type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="Masukkan email"
                            required>
                    </div>

                    <div class="form-group mb-4">
                        <label for="password" class="form-label">Password</label>

                        <input type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            required>
                    </div>

                    <button type="submit" class="btn btn-login py-2 w-100">
                        Login
                    </button>

                </form>
            </div>

            <div class="text-center mt-2">
                <small class="text-muted">
                    © 2026 Brawijaya Hospital
                </small>
            </div>

        </div>
    </div>

</body>
</html>
