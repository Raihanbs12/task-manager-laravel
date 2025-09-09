<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TaskManager</title>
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
        .btn-register {
            background: linear-gradient(90deg, #ff4d6d, #ff758f);
            color: #fff;
            font-weight: bold;
            border-radius: 12px;
            transition: 0.3s;
        }
        .btn-register:hover {
            background: linear-gradient(90deg, #ff758f, #ff4d6d);
            transform: translateY(-2px);
        }
        .login-link a {
            color: #ff4d6d;
            font-weight: bold;
            text-decoration: none;
        }
        .login-link a:hover {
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
                    <i class="bi bi-person-plus-fill"></i> Register Akun
                </div>
                <div class="card-body p-4">

                    {{-- Alert sukses --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    {{-- Error validation --}}
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">👤 Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-control" 
                                   value="{{ old('name') }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">📧 Alamat Email</label>
                            <input type="email" name="email" id="email" class="form-control" 
                                   value="{{ old('email') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">🔑 Password</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold">🔒 Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" 
                                   class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-register w-100 py-2">
                            Register 🚀
                        </button>
                    </form>
                </div>
            </div>

            {{-- Link Login --}}
            <div class="text-center mt-3 login-link">
                <p class="text-light">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}">Login di sini 🔐</a>
                </p>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
