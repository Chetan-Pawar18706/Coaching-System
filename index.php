<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduHub Coaching System</title>
    <link rel="icon" type="image/svg+xml" href="favicon.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <style>
        :root {
            --ink: #132238;
            --muted: #667085;
            --line: #d9e2ec;
            --surface: #ffffff;
            --soft: #f4f7fb;
            --blue: #2563eb;
            --green: #16a34a;
            --amber: #f59e0b;
            --red: #ef4444;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: #f7fafc;
        }

        a {
            text-decoration: none;
        }

        .site-shell {
            overflow: hidden;
            background:
                radial-gradient(circle at 12% 10%, rgba(37, 99, 235, .14), transparent 30%),
                radial-gradient(circle at 88% 18%, rgba(22, 163, 74, .14), transparent 28%),
                linear-gradient(180deg, #eef6ff 0%, #ffffff 58%, #f8fafc 100%);
        }

        .landing-nav {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(255, 255, 255, .86);
            border-bottom: 1px solid rgba(217, 226, 236, .8);
            backdrop-filter: blur(18px);
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(135deg, var(--blue), var(--green));
            box-shadow: 0 14px 30px rgba(37, 99, 235, .22);
        }

        .nav-link {
            color: var(--muted);
            font-weight: 600;
        }

        .nav-link:hover {
            color: var(--blue);
        }

        .hero {
            min-height: calc(100vh - 74px);
            display: flex;
            align-items: center;
            padding: 74px 0 54px;
        }

        .eyebrow {
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border: 1px solid rgba(37, 99, 235, .16);
            border-radius: 999px;
            color: #1d4ed8;
            background: rgba(255, 255, 255, .78);
            font-size: .88rem;
            font-weight: 700;
        }

        .hero h1 {
            max-width: 720px;
            margin: 18px 0;
            font-size: clamp(2.55rem, 5vw, 5.1rem);
            line-height: .98;
            letter-spacing: 0;
            font-weight: 800;
        }

        .hero-copy {
            max-width: 610px;
            color: var(--muted);
            font-size: 1.13rem;
            line-height: 1.75;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 30px 0 28px;
        }

        .btn-main,
        .btn-soft {
            min-height: 50px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border-radius: 12px;
            padding: 12px 20px;
            font-weight: 800;
        }

        .btn-main {
            color: #fff;
            background: linear-gradient(135deg, var(--blue), #0f9f75);
            box-shadow: 0 18px 36px rgba(37, 99, 235, .24);
        }

        .btn-main:hover {
            color: #fff;
            transform: translateY(-1px);
        }

        .btn-soft {
            color: var(--ink);
            background: rgba(255, 255, 255, .85);
            border: 1px solid var(--line);
        }

        .btn-soft:hover {
            color: var(--blue);
            border-color: rgba(37, 99, 235, .32);
        }

        .hero-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            max-width: 560px;
        }

        .metric {
            padding: 16px;
            border: 1px solid rgba(217, 226, 236, .86);
            border-radius: 8px;
            background: rgba(255, 255, 255, .78);
        }

        .metric strong {
            display: block;
            font-size: 1.45rem;
        }

        .metric span {
            color: var(--muted);
            font-size: .9rem;
        }

        .dashboard-preview {
            position: relative;
            max-width: 560px;
            margin-left: auto;
        }

        .preview-window {
            overflow: hidden;
            border: 1px solid rgba(217, 226, 236, .95);
            border-radius: 18px;
            background: var(--surface);
            box-shadow: 0 30px 80px rgba(19, 34, 56, .16);
        }

        .window-top {
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 0 18px;
            border-bottom: 1px solid var(--line);
            background: #fbfdff;
        }

        .dots {
            display: flex;
            gap: 7px;
        }

        .dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--line);
        }

        .preview-body {
            display: grid;
            grid-template-columns: 148px 1fr;
            min-height: 430px;
        }

        .preview-sidebar {
            padding: 18px 14px;
            color: #d8e4f8;
            background: #17243a;
        }

        .side-pill {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 8px;
            font-size: .86rem;
            font-weight: 700;
        }

        .side-pill.active {
            color: #fff;
            background: rgba(255, 255, 255, .12);
        }

        .preview-main {
            padding: 20px;
            background: #f8fafc;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin: 18px 0;
        }

        .stat-box,
        .chart-box,
        .activity-row {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
        }

        .stat-box {
            padding: 15px;
        }

        .stat-box i {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            margin-bottom: 14px;
            color: #fff;
        }

        .stat-box strong {
            display: block;
            font-size: 1.28rem;
        }

        .stat-box span,
        .activity-row span {
            color: var(--muted);
            font-size: .82rem;
        }

        .chart-box {
            padding: 18px;
        }

        .chart-bars {
            height: 118px;
            display: flex;
            align-items: end;
            gap: 9px;
            padding-top: 14px;
        }

        .chart-bars span {
            flex: 1;
            min-width: 12px;
            border-radius: 8px 8px 0 0;
            background: linear-gradient(180deg, var(--blue), #7dd3fc);
        }

        .activity-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 10px;
            padding: 12px;
        }

        .floating-note {
            position: absolute;
            right: -22px;
            bottom: 34px;
            max-width: 230px;
            padding: 14px;
            border: 1px solid rgba(217, 226, 236, .9);
            border-radius: 8px;
            background: rgba(255, 255, 255, .94);
            box-shadow: 0 18px 42px rgba(19, 34, 56, .14);
        }

        .section-band {
            padding: 74px 0;
            background: #fff;
        }

        .section-muted {
            background: var(--soft);
        }

        .section-title {
            max-width: 710px;
            margin: 0 auto 34px;
            text-align: center;
        }

        .section-title h2 {
            margin-bottom: 12px;
            font-size: clamp(2rem, 3vw, 3rem);
            font-weight: 800;
        }

        .section-title p {
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.7;
        }

        .role-card,
        .feature-card,
        .step-row {
            height: 100%;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
        }

        .role-card {
            display: flex;
            flex-direction: column;
            padding: 24px;
        }

        .role-icon,
        .feature-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            margin-bottom: 18px;
            color: #fff;
            font-size: 1.45rem;
        }

        .role-card h3,
        .feature-card h3 {
            font-size: 1.2rem;
            font-weight: 800;
        }

        .role-card p,
        .feature-card p {
            color: var(--muted);
            line-height: 1.65;
        }

        .role-card .btn {
            margin-top: auto;
            border-radius: 10px;
            font-weight: 800;
        }

        .feature-card {
            padding: 24px;
        }

        .step-row {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            padding: 20px;
        }

        .step-number {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #fff;
            background: var(--ink);
            font-weight: 800;
        }

        .cta-band {
            padding: 64px 0;
            color: #fff;
            background: #132238;
        }

        .cta-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .cta-box p {
            color: #c8d3e1;
        }

        .footer {
            padding: 26px 0;
            color: var(--muted);
            background: #fff;
            border-top: 1px solid var(--line);
        }

        @media (max-width: 991px) {
            .hero {
                padding-top: 46px;
            }

            .dashboard-preview {
                margin: 26px auto 0;
            }

            .floating-note {
                right: 18px;
            }
        }

        @media (max-width: 767px) {
            .hero-metrics,
            .stat-grid {
                grid-template-columns: 1fr;
            }

            .preview-body {
                grid-template-columns: 1fr;
            }

            .preview-sidebar {
                display: none;
            }

            .floating-note {
                position: static;
                margin-top: 14px;
                max-width: none;
            }

            .cta-box {
                align-items: flex-start;
                flex-direction: column;
            }

            .hero-actions a {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="site-shell">
        <header class="landing-nav">
            <nav class="container navbar navbar-expand-lg py-3">
                <a class="navbar-brand d-flex align-items-center gap-3 fw-bold" href="index.php">
                    <span class="brand-mark"><i class="ri-graduation-cap-line fs-4"></i></span>
                    <span>EduHub</span>
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
                    data-bs-target="#landingMenu" aria-controls="landingMenu" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <i class="ri-menu-line fs-2"></i>
                </button>
                <div class="collapse navbar-collapse" id="landingMenu">
                    <div class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                        <a class="nav-link" href="#roles">Portals</a>
                        <a class="nav-link" href="#features">Features</a>
                        <a class="nav-link" href="#workflow">Workflow</a>
                        <a class="btn btn-sm btn-outline-primary fw-bold px-3" href="auth/login.php">
                            <i class="ri-login-circle-line me-1"></i> Login
                        </a>
                    </div>
                </div>
            </nav>
        </header>

        <main>
            <section class="hero">
                <div class="container">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <div class="eyebrow">
                                <i class="ri-shield-check-line"></i>
                                Role-based coaching management
                            </div>
                            <h1>Run your coaching institute from one clean dashboard.</h1>
                            <p class="hero-copy">
                                EduHub brings students, teachers, batches, attendance, fees, and reports into a focused
                                PHP/MySQL system built for daily institute operations.
                            </p>
                            <div class="hero-actions">
                                <a href="auth/login.php" class="btn-main">
                                    <i class="ri-login-box-line"></i> Open Login
                                </a>
                                <a href="auth/teacher_register.php" class="btn-soft">
                                    <i class="ri-user-add-line"></i> Teacher Register
                                </a>
                            </div>
                            <div class="hero-metrics">
                                <div class="metric">
                                    <strong>3</strong>
                                    <span>Dedicated portals</span>
                                </div>
                                <div class="metric">
                                    <strong>Daily</strong>
                                    <span>Attendance tracking</span>
                                </div>
                                <div class="metric">
                                    <strong>Live</strong>
                                    <span>Fee status reports</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="dashboard-preview">
                                <div class="preview-window">
                                    <div class="window-top">
                                        <div class="dots" aria-hidden="true">
                                            <span></span><span></span><span></span>
                                        </div>
                                        <strong>EduHub Overview</strong>
                                        <i class="ri-notification-3-line text-primary fs-5"></i>
                                    </div>
                                    <div class="preview-body">
                                        <aside class="preview-sidebar">
                                            <div class="side-pill active"><i class="ri-dashboard-line"></i> Dashboard</div>
                                            <div class="side-pill"><i class="ri-user-3-line"></i> Students</div>
                                            <div class="side-pill"><i class="ri-group-line"></i> Batches</div>
                                            <div class="side-pill"><i class="ri-wallet-3-line"></i> Fees</div>
                                            <div class="side-pill"><i class="ri-file-chart-line"></i> Reports</div>
                                        </aside>
                                        <div class="preview-main">
                                            <div class="d-flex justify-content-between align-items-start gap-3">
                                                <div>
                                                    <span class="text-muted fw-semibold">Today</span>
                                                    <h2 class="h4 fw-bold mb-0">Institute Snapshot</h2>
                                                </div>
                                                <span class="badge text-bg-success rounded-pill">Active</span>
                                            </div>
                                            <div class="stat-grid">
                                                <div class="stat-box">
                                                    <i class="ri-user-3-line" style="background: var(--blue);"></i>
                                                    <strong>420</strong>
                                                    <span>Students</span>
                                                </div>
                                                <div class="stat-box">
                                                    <i class="ri-group-line" style="background: var(--green);"></i>
                                                    <strong>18</strong>
                                                    <span>Batches</span>
                                                </div>
                                                <div class="stat-box">
                                                    <i class="ri-checkbox-circle-line" style="background: var(--amber);"></i>
                                                    <strong>92%</strong>
                                                    <span>Attendance</span>
                                                </div>
                                                <div class="stat-box">
                                                    <i class="ri-money-rupee-circle-line" style="background: var(--red);"></i>
                                                    <strong>&#8377;84k</strong>
                                                    <span>Collected</span>
                                                </div>
                                            </div>
                                            <div class="chart-box">
                                                <div class="d-flex justify-content-between">
                                                    <strong>Attendance Trend</strong>
                                                    <span class="text-muted">7 days</span>
                                                </div>
                                                <div class="chart-bars" aria-hidden="true">
                                                    <span style="height: 58%;"></span>
                                                    <span style="height: 76%;"></span>
                                                    <span style="height: 64%;"></span>
                                                    <span style="height: 88%;"></span>
                                                    <span style="height: 72%;"></span>
                                                    <span style="height: 94%;"></span>
                                                    <span style="height: 82%;"></span>
                                                </div>
                                            </div>
                                            <div class="activity-row">
                                                <span><i class="ri-calendar-check-line me-1"></i> Attendance marked</span>
                                                <strong>12:30 PM</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="floating-note">
                                    <strong><i class="ri-flashlight-line text-warning me-1"></i> Quick actions</strong>
                                    <p class="mb-0 mt-1 text-muted small">Add students, record fees, and review reports without leaving the dashboard.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <section class="section-band" id="roles">
        <div class="container">
            <div class="section-title">
                <h2>One login, separate workspaces</h2>
                <p>Every user lands in the right portal with the tools they need for their role.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="role-card">
                        <span class="role-icon" style="background: var(--blue);"><i class="ri-admin-line"></i></span>
                        <h3>Admin Portal</h3>
                        <p>Manage students, teachers, batches, fee records, attendance entries, and institute reports.</p>
                        <a class="btn btn-outline-primary" href="auth/login.php">Admin Login</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="role-card">
                        <span class="role-icon" style="background: var(--green);"><i class="ri-presentation-line"></i></span>
                        <h3>Teacher Portal</h3>
                        <p>Open assigned batches, mark daily attendance, and review attendance reports quickly.</p>
                        <a class="btn btn-outline-success" href="auth/login.php">Teacher Login</a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="role-card">
                        <span class="role-icon" style="background: var(--amber);"><i class="ri-graduation-cap-line"></i></span>
                        <h3>Student Portal</h3>
                        <p>Check profile details, attendance percentage, fee status, and pending dues in one place.</p>
                        <a class="btn btn-outline-warning" href="auth/login.php">Student Login</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-band section-muted" id="features">
        <div class="container">
            <div class="section-title">
                <h2>Built around institute operations</h2>
                <p>Focused modules keep the system easy for staff to maintain and clear for students to use.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6">
                    <div class="feature-card">
                        <span class="feature-icon" style="background: var(--blue);"><i class="ri-team-line"></i></span>
                        <h3>Student Records</h3>
                        <p>Store learner details, assigned batches, contact information, and profile photos.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="feature-card">
                        <span class="feature-icon" style="background: var(--green);"><i class="ri-calendar-check-line"></i></span>
                        <h3>Attendance</h3>
                        <p>Teachers can mark daily attendance and admins can review class-level reports.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="feature-card">
                        <span class="feature-icon" style="background: var(--amber);"><i class="ri-wallet-3-line"></i></span>
                        <h3>Fee Tracking</h3>
                        <p>Record paid amounts, due amounts, payment dates, and receipt uploads.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="feature-card">
                        <span class="feature-icon" style="background: var(--red);"><i class="ri-bar-chart-box-line"></i></span>
                        <h3>Reports</h3>
                        <p>View operational summaries for attendance, payments, batches, and daily activity.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-band" id="workflow">
        <div class="container">
            <div class="section-title">
                <h2>A simple daily workflow</h2>
                <p>EduHub keeps routine coaching-center work organized from the first admission to monthly reporting.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="step-row">
                        <span class="step-number">1</span>
                        <div>
                            <h3 class="h5 fw-bold">Create batches</h3>
                            <p class="text-muted mb-0">Admins set up batches and assign teachers to the right class groups.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="step-row">
                        <span class="step-number">2</span>
                        <div>
                            <h3 class="h5 fw-bold">Manage students</h3>
                            <p class="text-muted mb-0">Students are added with batch, login, profile, and fee information.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="step-row">
                        <span class="step-number">3</span>
                        <div>
                            <h3 class="h5 fw-bold">Track progress</h3>
                            <p class="text-muted mb-0">Attendance and fee reports help staff act on pending work quickly.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="container">
            <div class="cta-box">
                <div>
                    <h2 class="fw-bold mb-2">Ready to manage your institute?</h2>
                    <p class="mb-0">Sign in with your assigned role and continue from your dashboard.</p>
                </div>
                <a href="auth/login.php" class="btn btn-light btn-lg fw-bold">
                    <i class="ri-login-circle-line me-2"></i> Go to Login
                </a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span>&copy; <?php echo date('Y'); ?> All rights reserved by Chetan Pawar.</span>
            <span>Admin, teacher, and student management platform.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
