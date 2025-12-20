<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SABSJS Guest House</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glass-bg: rgba(255, 255, 255, 0.1);
            --glass-border: rgba(255, 255, 255, 0.2);
            --text-dark: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background-color: #f8fafc;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            width: 100%;
        }

        /* Left Side - Brand Showcase */
        .brand-section {
            flex: 1.2;
            background: var(--primary-gradient);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            overflow: hidden;
            color: white;
        }

        .brand-section::before {
            content: '';
            position: absolute;
            width: 150%;
            height: 150%;
            background: radial-gradient(circle at center, rgba(255,255,255,0.1) 0%, transparent 60%);
            top: -25%;
            left: -25%;
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: 1px solid var(--glass-border);
            border-radius: 24px;
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            z-index: 2;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: fadeInUp 0.8s ease-out;
        }

        .brand-logo {
            width: 120px;
            height: 120px;
            object-fit: contain;
            background: white;
            border-radius: 20px;
            padding: 10px;
            margin-bottom: 1.5rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .brand-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .brand-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 300;
        }

        /* Right Side - Login Form */
        .form-section {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
        }

        .login-form-wrapper {
            width: 100%;
            max-width: 420px;
            animation: fadeInRight 0.8s ease-out;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            color: var(--text-muted);
            margin-bottom: 2.5rem;
        }

        .form-floating > .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            height: 60px; /* Taller inputs */
            padding-left: 20px; /* More space for text */
        }
        
        .form-floating > .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }
        
        .form-floating > label {
            padding-left: 20px;
            padding-top: 18px; /* Center label vertically initially */
        }

        /* Adjust label position when focused or has value */
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
             transform: scale(0.85) translateY(-0.8rem) translateX(0.15rem);
             color: #667eea;
             font-weight: 600;
        }

        .btn-primary-gradient {
            background: var(--primary-gradient);
            border: none;
            border-radius: 12px;
            font-weight: 600;
            padding: 1rem;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
            box-shadow: 0 10px 20px -5px rgba(102, 126, 234, 0.4);
        }

        .btn-primary-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(102, 126, 234, 0.5);
        }

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Responsive */
        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
            }
            .brand-section {
                flex: none;
                padding: 3rem 1.5rem;
                min-height: 40vh;
            }
            .glass-card {
                padding: 2rem;
            }
            .brand-logo {
                width: 80px;
                height: 80px;
            }
            .brand-title { font-size: 1.8rem; }
            .form-section {
                flex: 1;
                padding: 3rem 1.5rem;
                border-top-left-radius: 30px;
                border-top-right-radius: 30px;
                margin-top: -30px;
                z-index: 10;
                box-shadow: 0 -10px 30px rgba(0,0,0,0.05);
            }
        }
    </style>
</head>
<body>

<div class="login-container">
    <!-- Left Side Overview -->
    <div class="brand-section">
        <div class="glass-card">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="brand-logo">
            <h1 class="brand-title">Welcome Back!</h1>
            <p class="brand-subtitle">SABSJS आवास-निवास Management Portal</p>
            <p class="mt-4 small opacity-75">Streamlining accommodation & registration efficiently.</p>
        </div>
    </div>

    <!-- Right Side Form -->
    <div class="form-section">
        <div class="login-form-wrapper">
            <h2 class="form-title">Account Login</h2>
            <p class="form-subtitle">Please enter your credentials to access your account.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Input -->
                <div class="form-floating mb-4">
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required autofocus value="{{ old('email') }}">
                    <label for="email">Email Address</label>
                    @error('email')
                        <small class="text-danger ps-2 fw-medium d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="form-floating mb-4">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    <label for="password">Password</label>
                    @error('password')
                        <small class="text-danger ps-2 fw-medium d-block mt-1">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Extras -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label text-secondary" for="remember">
                            Remember me
                        </label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-decoration-none fw-semibold" style="color: #667eea;">
                            Forgot Password?
                        </a>
                    @endif
                </div>

                <!-- Action Button -->
                <button type="submit" class="btn btn-primary btn-primary-gradient">
                    Secure Sign In <i class="bi bi-arrow-right-short ms-2 align-middle fs-4"></i>
                </button>
            </form>
            
            <p class="text-center mt-5 text-muted small">
                &copy; {{ date('Y') }} SABSJS. All rights reserved.
            </p>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>