<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BPM Mutiara Bunda</title>
    
    <!-- Google Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <style>
        :root {
            --mb-primary: #147d73;
            --mb-primary-dark: #0f665e;
            --mb-primary-soft: #e6f4f2;
            --mb-gray-50: #f9fafb;
            --mb-gray-100: #f3f4f6;
            --mb-gray-200: #e5e7eb;
            --mb-gray-600: #4b5563;
            --mb-gray-900: #111827;
        }

        body {
            background-color: #f4f6f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Source Sans Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--mb-gray-900);
        }

        .login-box {
            width: 400px;
            margin: 20px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-logo a {
            color: var(--mb-primary-dark);
            font-size: 2.1rem;
            font-weight: 300;
            text-decoration: none;
        }

        .login-logo b {
            font-weight: 700;
        }

        .card {
            border: none;
            border-top: 3px solid var(--mb-primary);
            border-radius: 4px;
            box-shadow: 0 0 1px rgba(0,0,0,.125), 0 1px 3px rgba(0,0,0,.2);
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(0,0,0,.125);
            padding: 1.5rem 1.25rem;
            text-align: center;
        }

        .card-header p {
            margin-bottom: 0;
            color: var(--mb-gray-600);
            font-size: 1rem;
        }

        .card-body {
            padding: 1.25rem;
        }

        .form-control {
            border-radius: 0;
            border: 1px solid var(--mb-gray-300);
            padding: 0.75rem 1rem;
        }

        .form-control:focus {
            border-color: var(--mb-primary);
            box-shadow: none;
        }

        .input-group-text {
            background-color: transparent;
            border-radius: 0;
            border: 1px solid var(--mb-gray-300);
            border-left: none;
            color: #777;
        }

        .btn-primary {
            background-color: var(--mb-primary);
            border-color: var(--mb-primary);
            border-radius: 4px;
            padding: 0.6rem 1rem;
            font-weight: 600;
            width: 100%;
            transition: all 0.2s;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--mb-primary-dark) !important;
            border-color: var(--mb-primary-dark) !important;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .form-check-input:checked {
            background-color: var(--mb-primary);
            border-color: var(--mb-primary);
        }

        .login-footer {
            margin-top: 1.5rem;
            text-align: center;
        }

        .login-footer a {
            color: var(--mb-primary);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 4px;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <div class="login-logo">
            <a href="{{ route('home') }}"><b>Mutiara</b>Bunda</a>
        </div>

        <div class="card">
            <div class="card-header">
                <p>Silakan login untuk memulai sesi Anda</p>
            </div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        {{ $errors->first('username') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="input-group mb-3">
                        <input type="text" 
                               name="username" 
                               class="form-control @error('username') is-invalid @enderror" 
                               placeholder="Username"
                               value="{{ old('username') }}" 
                               required 
                               autofocus>
                        <div class="input-group-append">
                            <div class="input-group-text h-100">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="password" 
                               name="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               placeholder="Password" 
                               required>
                        <div class="input-group-append">
                            <div class="input-group-text h-100">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row align-items-center mb-3">
                        <div class="col-8">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label text-muted" for="remember">
                                    Ingat Saya
                                </label>
                            </div>
                        </div>
                        <div class="col-4">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                    </div>
                </form>

                <div class="login-footer">
                    <a href="{{ route('home') }}">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Halaman Utama
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
