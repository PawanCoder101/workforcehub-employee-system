<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GrawioEMS - Next-Gen Employee Management System</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-main: #f0f4f8;
            --bg-card: #ffffff;
            --primary-gradient: linear-gradient(135deg, #9333ea, #db2777);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: rgba(0, 0, 0, 0.06);
        }

        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: var(--bg-main);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: rgba(240, 244, 248, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border-color);
            padding: 15px 0;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--text-main) !important;
        }

        .brand-logo-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--primary-gradient);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(219, 39, 119, 0.25);
        }

        .btn-nav-login {
            background: #ffffff;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            border-radius: 50px;
            padding: 8px 22px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.2s;
            text-decoration: none;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
        }

        .btn-nav-login:hover {
            background: #f8fafc;
            color: #db2777;
            border-color: rgba(219, 39, 119, 0.3);
        }

        .btn-nav-register {
            background: var(--primary-gradient);
            border: none;
            color: #fff;
            border-radius: 50px;
            padding: 8px 22px;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: 0 4px 15px rgba(219, 39, 119, 0.3);
            transition: 0.2s;
            text-decoration: none;
        }

        .btn-nav-register:hover {
            opacity: 0.92;
            color: #fff;
        }

        /* Hero Section */
        .hero-section {
            padding: 140px 0 90px 0;
            background: radial-gradient(circle at 50% 20%, rgba(147, 51, 234, 0.08) 0%, transparent 60%);
            text-align: center;
        }

        .hero-badge {
            background: rgba(219, 39, 119, 0.08);
            border: 1px solid rgba(219, 39, 119, 0.2);
            color: #db2777;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }

        .hero-title {
            font-weight: 800;
            font-size: 3.2rem;
            letter-spacing: -1px;
            margin-bottom: 20px;
            line-height: 1.2;
            color: var(--text-main);
        }

        .hero-title span {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            color: var(--text-muted);
            font-size: 1.15rem;
            max-width: 650px;
            margin: 0 auto 35px auto;
            line-height: 1.6;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-bottom: 50px;
        }

        .btn-primary-custom {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 8px 25px rgba(219, 39, 119, 0.3);
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-primary-custom:hover {
            opacity: 0.92;
            color: white;
            transform: translateY(-2px);
        }

        /* Stats Section */
        .stats-section {
            background: #ffffff;
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            padding: 40px 0;
            margin-bottom: 50px;
        }

        .stat-box h3 {
            font-weight: 800;
            font-size: 2rem;
            color: #9333ea;
            margin-bottom: 5px;
        }

        .stat-box p {
            color: var(--text-muted);
            margin: 0;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Features Cards */
        .features-section {
            padding: 60px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-weight: 800;
            font-size: 2.3rem;
            color: var(--text-main);
            margin-bottom: 12px;
        }

        .section-title p {
            color: var(--text-muted);
            font-size: 1.05rem;
        }

        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            padding: 35px 30px;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
            border-color: rgba(219, 39, 119, 0.2);
        }

        .feature-icon {
            width: 50px;
            height: 50px;
            background: rgba(147, 51, 234, 0.08);
            color: #9333ea;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 20px;
        }

        .feature-card h4 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-main);
        }

        .feature-card p {
            color: var(--text-muted);
            font-size: 0.92rem;
            margin: 0;
            line-height: 1.5;
        }

        /* Testimonials Section */
        .testimonials-section {
            padding: 70px 0;
            background: rgba(255, 255, 255, 0.5);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .testimonial-card {
            background: #ffffff;
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.02);
            height: 100%;
        }

        .testimonial-card p {
            color: var(--text-main);
            font-size: 0.95rem;
            font-style: italic;
            margin-bottom: 15px;
        }

        .client-info h6 {
            margin: 0;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .client-info span {
            color: var(--text-muted);
            font-size: 0.8rem;
        }

        /* Footer */
        footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 60px 0 30px 0;
        }

        footer h5 {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        footer ul {
            padding: 0;
            list-style: none;
        }

        footer ul li {
            margin-bottom: 10px;
        }

        footer ul li a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.2s;
        }

        footer ul li a:hover {
            color: #ffffff;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 40px;
            padding-top: 25px;
            text-align: center;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <div class="brand-logo-icon">
                    <svg width="22" height="22" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="14" cy="13" r="3.5" fill="white"/>
                        <path d="M8 25C8 23.067 9.567 21.5 11.5 21.5H16.5C18.433 21.5 20 23.067 20 25V26H8V25Z" fill="white"/>
                        <circle cx="23" cy="16" r="2.5" fill="white" fill-opacity="0.7"/>
                        <path d="M19.5 24C19.5 22.8954 20.3954 22 21.5 22H24.5C25.6046 22 26.5 22.8954 26.5 24H25H19.5V24Z" fill="white" fill-opacity="0.7"/>
                    </svg>
                </div>
                Grawio<span style="color: #db2777;">EMS</span>
            </a>
            <div class="ms-auto d-flex align-items: center gap-2">
                <a href="{{ url('/login') }}" class="btn-nav-login">Sign In</a>
                <a href="{{ url('/register') }}" class="btn-nav-register">Get Started</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <span class="hero-badge"><i class="bi bi-stars me-1"></i> Powering Modern Workforces</span>
            <h1 class="hero-title">Manage Your Employees with <br><span>Absolute Precision</span></h1>
            <p class="hero-subtitle">A powerful, secure, and intuitive Employee Management System designed to streamline attendance, payroll, departments, and records effortlessly.</p>
            <div class="hero-buttons">
                <a href="{{ url('/register') }}" class="btn-primary-custom">Explore Dashboard <i class="bi bi-arrow-right ms-2"></i></a>
                <a href="{{ url('/login') }}" class="btn-nav-login px-4 py-3">Admin Login</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <h3>100%</h3>
                        <p>Data Accuracy</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <h3>24/7</h3>
                        <p>Attendance Monitoring</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <h3>Secure</h3>
                        <p>Payroll & Records</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-box">
                        <h3>Fast</h3>
                        <p>Department Management</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-title">
                <h2>Everything You Need to Manage Your Team</h2>
                <p>Powerful modules built specifically to handle modern corporate HR operations seamlessly.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon"><i class="bi bi-people-fill"></i></div>
                        <h4>Employee Directory</h4>
                        <p>Keep track of all team members, personal details, roles, and profiles in one centralized database.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="color: #db2777; background: rgba(219,39,119,0.08);"><i class="bi bi-building-fill"></i></div>
                        <h4>Departments Management</h4>
                        <p>Organize your workforce into distinct departments with structured hierarchies and role assignments.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="color: #3b82f6; background: rgba(59,130,246,0.08);"><i class="bi bi-calendar-check-fill"></i></div>
                        <h4>Attendance Tracking</h4>
                        <p>Monitor daily attendance, track working hours, and maintain accurate logs effortlessly.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="color: #10b981; background: rgba(16,185,129,0.08);"><i class="bi bi-cash-stack"></i></div>
                        <h4>Salary & Payroll</h4>
                        <p>Manage employee salaries, financial records, and payout structures securely and accurately.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="color: #f59e0b; background: rgba(245,158,11,0.08);"><i class="bi bi-journal-check"></i></div>
                        <h4>Leave Management</h4>
                        <p>Handle leave requests, approvals, and tracking history with complete transparency.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon" style="color: #6366f1; background: rgba(99,102,241,0.08);"><i class="bi bi-shield-lock-fill"></i></div>
                        <h4>Secure Access Control</h4>
                        <p>Role-based security ensuring your company records and private data remain protected.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-title">
                <h2>Trusted by HR Managers</h2>
                <p>See how GrawioEMS transforms day-to-day workforce management.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p>"GrawioEMS has completely streamlined how we track attendance and manage departments. Extremely easy to use!"</p>
                        <div class="client-info">
                            <h6>Rahul Sharma</h6>
                            <span>HR Operations Lead</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p>"Managing employee salaries and records used to take hours. With GrawioEMS, it's done in just a few clicks."</p>
                        <div class="client-info">
                            <h6>Priya Verma</h6>
                            <span>Finance Manager</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p>"Clean interface, lightning-fast dashboard, and secure authentication. Highly recommended for growing teams!"</p>
                        <div class="client-info">
                            <h6>Amit Kumar</h6>
                            <span>System Administrator</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-md-5">
                    <h5 class="text-white d-flex align-items-center gap-2">
                        <div class="brand-logo-icon" style="width: 32px; height: 32px;">
                            <svg width="18" height="18" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="14" cy="13" r="3.5" fill="white"/>
                                <path d="M8 25C8 23.067 9.567 21.5 11.5 21.5H16.5C18.433 21.5 20 23.067 20 25V26H8V25Z" fill="white"/>
                                <circle cx="23" cy="16" r="2.5" fill="white" fill-opacity="0.7"/>
                                <path d="M19.5 24C19.5 22.8954 20.3954 22 21.5 22H24.5C25.6046 22 26.5 22.8954 26.5 24H25H19.5V24Z" fill="white" fill-opacity="0.7"/>
                            </svg>
                        </div>
                        Grawio<span style="color: #db2777;">EMS</span>
                    </h5>
                    <p class="small text-muted pe-4">The ultimate Employee Management System designed to simplify workforce operations, attendance, and payroll administration.</p>
                </div>
                <div class="col-md-3">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="{{ url('/') }}">Home</a></li>
                        <li><a href="{{ url('/login') }}">Sign In</a></li>
                        <li><a href="{{ url('/register') }}">Register</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Support</h5>
                    <ul class="small text-muted">
                        <li><i class="bi bi-envelope me-2"></i> support@grawioems.com</li>
                        <li><i class="bi bi-geo-alt me-2"></i> Gurugram, Haryana, India</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="m-0">&copy; 2026 GrawioEMS. All rights reserved. Built with passion for excellence.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>