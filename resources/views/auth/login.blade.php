<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TaskManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #ff4d6d, #1a1a1a);
            font-family: 'Poppins', sans-serif;
        }
        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }
        .card-header {
            background: linear-gradient(90deg, #ff4d6d, #ff758f);
            color: #fff;
            font-weight: bold;
            font-size: 1.3rem;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #ddd;
        }
        .btn-login {
            background: linear-gradient(90deg, #ff4d6d, #ff758f);
            color: #fff;
            font-weight: bold;
            border-radius: 12px;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: linear-gradient(90deg, #ff758f, #ff4d6d);
            transform: translateY(-2px);
        }
        .register-link a {
            color: #ff4d6d;
            font-weight: bold;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg">
                    <div class="card-header text-center py-3">
                        <i class="bi bi-shield-lock-fill"></i> Login
                    </div>
                    <div class="card-body p-4">
                        {{-- Error Message --}}
                        @if($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        {{-- Form Login --}}
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">📧 Email</label>
                                <input type="email" name="email" id="email" 
                                       class="form-control" placeholder="Masukkan email kamu" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">🔑 Password</label>
                                <input type="password" name="password" id="password" 
                                       class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" class="btn btn-login w-100 py-2">
                                Login 🔥
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Link Register --}}
                <div class="text-center mt-3 register-link">
                    <p class="text-light">
                        Belum punya akun? 
                        <a href="{{ route('register') }}">Register dulu bro 😎</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
