<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GrawioEMS</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Background Image with Dark Gradient Overlay */
            background: linear-gradient(rgba(7, 5, 15, 0.75), rgba(7, 5, 15, 0.85)), 
                        url('https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=80') no-repeat center center fixed;
            background-size: cover;
            color: #ffffff;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 25px; 
        }

        /* 100% Perfect Centered Flex Alignment for Logo & Text */
        .brand-header-box {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 28px;
            width: 100%;
        }

        .brand-logo-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #9333ea, #db2777);
            border-radius: 14px;
            box-shadow: 0 8px 22px rgba(219, 39, 119, 0.4);
            flex-shrink: 0;
        }

        .login-header-text {
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: left;
        }

        .login-header-text h2 {
            font-weight: 700;
            font-size: 1.75rem;
            color: #ffffff;
            margin: 0 0 2px 0;
            line-height: 1.1;
        }

        .login-header-text p {
            color: rgba(255, 255, 255, 0.65);
            font-size: 0.85rem;
            margin: 0;
            line-height: 1.2;
        }

        /* Toggle Switcher Tab */
        .auth-tabs {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            padding: 5px;
            display: flex;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .auth-tab.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Glassmorphism Input Fields */
        .form-floating-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.15) !important;
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px !important;
            color: #ffffff !important;
            padding: 14px 45px 14px 45px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.22) !important;
            border-color: #db2777;
            box-shadow: 0 0 0 4px rgba(219, 39, 119, 0.25);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            z-index: 10;
        }

        /* Password Eye Toggle Icon */
        .toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 1.1rem;
            cursor: pointer;
            z-index: 10;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #ffffff;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 0.88rem;
            color: #cbd5e1;
        }

        .form-check-input {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .form-check-input:checked {
            background-color: #db2777;
            border-color: #db2777;
        }

        .forgot-link {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        /* Grawio Pink Signature Action Button */
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #9333ea, #db2777);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            padding: 13px;
            box-shadow: 0 8px 25px rgba(219, 39, 119, 0.4);
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        .btn-login:active {
            transform: scale(0.98);
        }

        /* Divider & Footer */
        .divider {
            text-align: center;
            border-bottom: 1px dashed rgba(255, 255, 255, 0.2);
            line-height: 0.1em;
            margin: 25px 0;
        }

        .divider span {
            background: #07050f;
            padding: 0 15px;
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.8rem;
        }

        .register-footer {
            text-align: center;
            font-size: 0.88rem;
            color: #94a3b8;
        }

        .register-footer a {
            color: #db2777;
            text-decoration: none;
            font-weight: 600;
            margin-left: 4px;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- Perfectly Aligned Brand Header Box -->
    <div class="brand-header-box">
        <div class="brand-logo-icon">
            <svg width="28" height="28" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="14" cy="13" r="3.5" fill="white"/>
                <path d="M8 25C8 23.067 9.567 21.5 11.5 21.5H16.5C18.433 21.5 20 23.067 20 25V26H8V25Z" fill="white"/>
                <circle cx="23" cy="16" r="2.5" fill="white" fill-opacity="0.7"/>
                <path d="M19.5 24C19.5 22.8954 20.3954 22 21.5 22H24.5C25.6046 22 26.5 22.8954 26.5 24V25H19.5V24Z" fill="white" fill-opacity="0.7"/>
            </svg>
        </div>
        <div class="login-header-text">
            <h2>Grawio<span style="color: #db2777;">EMS</span></h2>
            <p>Login to your dashboard</p>
        </div>
    </div>

    <!-- Toggle Switcher Tab -->
    <div class="auth-tabs">
        <a href="{{ url('/login') }}" class="auth-tab active">Login</a>
        <a href="{{ url('/register') }}" class="auth-tab">Sign Up</a>
    </div>

    <form action="{{ url('/login') }}" method="POST" id="loginForm">
        @csrf

        <!-- Email Field -->
        <div class="form-floating-custom">
            <i class="bi bi-envelope input-icon"></i>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required value="{{ old('email') }}">
        </div>

        <!-- Password Field with View Icon -->
        <div class="form-floating-custom">
            <i class="bi bi-lock input-icon"></i>
            <input type="password" name="password" id="passwordField" class="form-control" placeholder="Enter your password" required>
            <i class="bi bi-eye-slash toggle-password" id="togglePasswordBtn"></i>
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="form-options">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-white-50" for="remember" style="font-size: 0.85rem;">Remember me</label>
            </div>
            <a href="#" class="forgot-link">Forgot Password?</a>
        </div>

        <!-- Submit Button with Fingerprint Icon & Right-side White Spinner Loader -->
        <button type="submit" class="btn-login" id="submitBtn">
            <i class="bi bi-fingerprint"></i>
            <span class="btn-text">Login</span>
        </button>

        @error('email')
        <div class="alert alert-danger mt-3 py-2 small bg-danger bg-opacity-20 border-danger text-white text-center">{{ $message }}</div>
        @enderror
    </form>

    <div class="divider"><span>or continue with</span></div>

    <div class="register-footer">
        Don’t have an account? 
        <a href="{{ url('/register') }}">Create an account</a>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Scripts for Password Toggle & Button Loader -->
<script>
    // Password View / Hide Toggle
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordField = document.getElementById('passwordField');

    togglePasswordBtn.addEventListener('click', function () {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });

    // Form Submit & Button Right-Side Spinner Animation
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const form = this;
        if (form.checkValidity()) {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            // Button text change aur right side me white Bootstrap spinner
            btn.innerHTML = `<i class="bi bi-fingerprint"></i> <span>Logging in...</span> <span class="spinner-border spinner-border-sm ms-2 text-white" role="status" aria-hidden="true"></span>`;
        }
    });
</script>

</body>
</html>