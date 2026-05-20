<?php
require("../includes/db.php");
session_start();

if (isset($_POST['btnLogin'])) {
    $username = mysqli_real_escape_string($conc, trim($_POST['username']));
    $password = mysqli_real_escape_string($conc, trim($_POST['password']));
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';

    if ($role == "Admin") {
        $res = mysqli_query($conc, "SELECT * FROM admins WHERE username='$username' AND password='$password'");
        if (mysqli_num_rows($res)) {
            $_SESSION['admin'] = $username;
            header("Location: ../admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid Admin Credentials";
        }
    } elseif ($role == "Teacher") {
        $res = mysqli_query($conc, "SELECT * FROM teachers WHERE email='$username' AND password='$password'");
        if (mysqli_num_rows($res)) {
            $row = mysqli_fetch_assoc($res);
            $_SESSION['teacher_id'] = $row['id'];
            header("Location: ../teacher/dashboard.php");
            exit();
        } else {
            $error = "Invalid Teacher Credentials";
        }
    } elseif ($role == "Student") {
        $res = mysqli_query($conc, "SELECT * FROM students WHERE (email='$username' OR student_id='$username') AND password='$password'");
        if (mysqli_num_rows($res)) {
            $row = mysqli_fetch_assoc($res);
            $_SESSION['student_id'] = $row['id'];
            header("Location: ../student/dashboard.php");
            exit();
        } else {
            $error = "Invalid Student Credentials";
        }
    } else {
        $error = "Please select a valid role.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>EduHub - Login</title>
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
            min-height: 100vh;
            margin: 0;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 10% 15%, rgba(37, 99, 235, .15), transparent 28%),
                radial-gradient(circle at 90% 12%, rgba(22, 163, 74, .15), transparent 26%),
                linear-gradient(180deg, #eef6ff 0%, #ffffff 64%, #f8fafc 100%);
        }

        a {
            text-decoration: none;
        }

        .auth-shell {
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        .auth-panel {
            width: 46%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 34px;
            color: #fff;
            background: #132238;
        }

        .brand-line {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            font-weight: 800;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--blue), var(--green));
            box-shadow: 0 14px 30px rgba(37, 99, 235, .24);
        }

        .panel-copy {
            max-width: 520px;
            margin: auto 0;
        }

        .panel-copy h1 {
            margin-bottom: 18px;
            font-size: clamp(2.45rem, 4vw, 4.3rem);
            line-height: 1;
            font-weight: 800;
        }

        .panel-copy p,
        .panel-footer {
            color: #c8d3e1;
        }

        .panel-list {
            display: grid;
            gap: 12px;
            margin-top: 28px;
        }

        .panel-list span {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 8px;
            background: rgba(255, 255, 255, .06);
            font-weight: 700;
        }

        .auth-content {
            width: 54%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 34px;
        }

        .auth-card {
            width: 100%;
            max-width: 520px;
            border: 1px solid rgba(217, 226, 236, .95);
            border-radius: 18px;
            background: rgba(255, 255, 255, .92);
            box-shadow: 0 30px 80px rgba(19, 34, 56, .14);
            backdrop-filter: blur(18px);
        }

        .auth-card-inner {
            padding: 34px;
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
            background: rgba(37, 99, 235, .07);
            font-size: .86rem;
            font-weight: 800;
        }

        .auth-card h2 {
            margin: 18px 0 8px;
            font-size: 2rem;
            font-weight: 800;
        }

        .auth-card p {
            color: var(--muted);
        }

        .form-label {
            color: var(--ink);
            font-weight: 800;
        }

        .form-control,
        .form-select,
        .input-group-text,
        .password-toggle {
            min-height: 52px;
            border-color: var(--line);
            border-radius: 12px;
        }

        .form-control,
        .form-select {
            color: var(--ink);
            background-color: #fff;
            font-weight: 600;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .11);
        }

        .input-group-text {
            color: var(--muted);
            background: #f8fafc;
        }

        .input-group .form-control {
            border-left: 0;
            border-radius: 0 12px 12px 0;
        }

        .input-group .input-group-text {
            border-radius: 12px 0 0 12px;
        }

        .input-group.has-toggle .form-control {
            border-right: 0;
            border-radius: 0;
        }

        .password-toggle {
            border-left: 0;
            border-radius: 0 12px 12px 0;
            background: #fff;
        }

        .btn-main {
            min-height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: 0;
            border-radius: 12px;
            color: #fff;
            background: linear-gradient(135deg, var(--blue), #0f9f75);
            font-weight: 800;
            box-shadow: 0 18px 36px rgba(37, 99, 235, .22);
        }

        .btn-main:hover {
            color: #fff;
            transform: translateY(-1px);
        }

        .auth-links {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 34px;
            border-top: 1px solid var(--line);
            background: #fbfdff;
            border-radius: 0 0 18px 18px;
        }

        .auth-links a {
            color: var(--blue);
            font-weight: 800;
        }

        @media (max-width: 991px) {
            .auth-shell {
                display: block;
            }

            .auth-panel,
            .auth-content {
                width: 100%;
                min-height: auto;
            }

            .auth-panel {
                padding: 24px;
            }

            .panel-copy {
                margin: 48px 0 8px;
            }
        }

        @media (max-width: 575px) {
            .auth-content {
                padding: 18px;
            }

            .auth-card-inner {
                padding: 24px;
            }

            .auth-links {
                padding: 16px 24px;
            }
        }
    </style>
</head>

<body>
    <main class="auth-shell">
        <section class="auth-panel">
            <a class="brand-line" href="../index.php">
                <span class="brand-mark"><i class="ri-graduation-cap-line fs-4"></i></span>
                <span>EduHub</span>
            </a>

            <div class="panel-copy">
                <h1>Welcome back to your coaching workspace.</h1>
                <p class="lead mb-0">Select your role and continue to the dashboard built for your daily work.</p>
                <div class="panel-list">
                    <span><i class="ri-admin-line"></i> Admin management dashboard</span>
                    <span><i class="ri-presentation-line"></i> Teacher attendance tools</span>
                    <span><i class="ri-graduation-cap-line"></i> Student progress portal</span>
                </div>
            </div>

            <div class="panel-footer small">
                Secure role-based access for admins, teachers, and students.
            </div>
        </section>

        <section class="auth-content">
            <div class="auth-card">
                <div class="auth-card-inner">
                    <span class="eyebrow"><i class="ri-login-circle-line"></i> Role login</span>
                    <h2>Sign in</h2>
                    <p class="mb-4">Use your assigned role and account details to open EduHub.</p>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
                            <i class="ri-error-warning-line fs-5"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="post" id="loginForm">
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="">Choose your role</option>
                                <option value="Admin">Administrator</option>
                                <option value="Teacher">Teacher</option>
                                <option value="Student">Student</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">Email or username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="ri-user-line"></i></span>
                                <input type="text" name="username" id="username" class="form-control"
                                    placeholder="Enter email, username, or student ID" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between gap-3">
                                <label for="password" class="form-label">Password</label>
                                <a class="fw-bold small" href="forgot_password.php">Forgot password?</a>
                            </div>
                            <div class="input-group has-toggle">
                                <span class="input-group-text"><i class="ri-lock-line"></i></span>
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Enter password" required>
                                <button class="btn password-toggle" type="button" id="togglePassword"
                                    aria-label="Show password">
                                    <i class="ri-eye-line"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" name="btnLogin" class="btn btn-main w-100 mt-2">
                            <i class="ri-login-box-line"></i> Sign in
                        </button>
                    </form>
                </div>

                <div class="auth-links">
                    <a href="../index.php"><i class="ri-arrow-left-line me-1"></i> Homepage</a>
                    <a href="teacher_register.php"><i class="ri-user-add-line me-1"></i> Teacher registration</a>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'ri-eye-off-line' : 'ri-eye-line';
            this.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
        });

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('role').focus();
        });
    </script>
</body>

</html>
