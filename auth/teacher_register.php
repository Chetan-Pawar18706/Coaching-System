<?php
require("../includes/db.php");

$msg = "";
$msg_type = "info";
$teacher_registration_code = "";

$code_query = mysqli_query($conc, "SELECT setting_value FROM app_settings WHERE setting_key='teacher_registration_code' LIMIT 1");
if ($code_query && mysqli_num_rows($code_query) > 0) {
    $code_row = mysqli_fetch_assoc($code_query);
    $teacher_registration_code = $code_row['setting_value'];
}

if (isset($_POST['btnRegister'])) {
    $name = mysqli_real_escape_string($conc, trim($_POST['name']));
    $email = mysqli_real_escape_string($conc, trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $batch = mysqli_real_escape_string($conc, trim($_POST['batch']));
    $security_code = trim($_POST['security_code']);

    if (empty($name) || empty($email) || empty($password) || empty($confirm_password) || empty($batch) || empty($security_code)) {
        $msg = "All fields are required.";
        $msg_type = "danger";
    } elseif ($password !== $confirm_password) {
        $msg = "Passwords do not match.";
        $msg_type = "danger";
    } elseif ($teacher_registration_code === "" || $security_code !== $teacher_registration_code) {
        $msg = "Invalid security code. Teacher registration requires admin authorization.";
        $msg_type = "danger";
    } elseif (empty($batch) || !is_numeric($batch)) {
        $msg = "Please select a valid batch for the teacher.";
        $msg_type = "danger";
    } else {
        $check = mysqli_query($conc, "SELECT * FROM teachers WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $msg = "Teacher with this email already exists.";
            $msg_type = "warning";
        } else {
            $password_safe = mysqli_real_escape_string($conc, $password);
            $batch = intval($batch);
            $res = mysqli_query($conc, "INSERT INTO teachers(name,email,password,batch_assigned) VALUES('$name','$email','$password_safe',$batch)");
            if ($res) {
                $msg = "Teacher registered successfully. They can now login with their email and password.";
                $msg_type = "success";
            } else {
                $msg = "Error in registration. Please try again.";
                $msg_type = "danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>EduHub - Teacher Registration</title>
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
            width: 42%;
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
            font-size: clamp(2.35rem, 4vw, 4rem);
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
            width: 58%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 34px;
        }

        .auth-card {
            width: 100%;
            max-width: 680px;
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

        .security-note {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px;
            border: 1px solid rgba(245, 158, 11, .3);
            border-radius: 8px;
            color: #8a5a00;
            background: rgba(245, 158, 11, .1);
            font-weight: 700;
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
                <h1>Create a teacher account with admin approval.</h1>
                <p class="lead mb-0">Register a teacher, assign the correct batch, and let them start marking attendance from their own portal.</p>
                <div class="panel-list">
                    <span><i class="ri-shield-keyhole-line"></i> Admin security code required</span>
                    <span><i class="ri-group-line"></i> Batch assignment during registration</span>
                    <span><i class="ri-login-box-line"></i> Login enabled after approval</span>
                </div>
            </div>

            <div class="panel-footer small">
                Only authorized staff should create teacher accounts.
            </div>
        </section>

        <section class="auth-content">
            <div class="auth-card">
                <div class="auth-card-inner">
                    <span class="eyebrow"><i class="ri-user-add-line"></i> Teacher registration</span>
                    <h2>Register teacher</h2>
                    <p class="mb-4">Enter teacher details, choose the assigned batch, and provide the admin security code.</p>

                    <?php if ($msg != ""): ?>
                        <div class="alert alert-<?php echo $msg_type; ?> d-flex align-items-center gap-2" role="alert">
                            <i class="ri-information-line fs-5"></i>
                            <span><?php echo htmlspecialchars($msg); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="post" id="registerForm">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ri-user-line"></i></span>
                                    <input type="text" name="name" id="name" class="form-control"
                                        placeholder="Teacher full name" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ri-mail-line"></i></span>
                                    <input type="email" name="email" id="email" class="form-control"
                                        placeholder="teacher@example.com" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group has-toggle">
                                    <span class="input-group-text"><i class="ri-lock-line"></i></span>
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="Create password" required>
                                    <button class="btn password-toggle" type="button" id="togglePassword"
                                        aria-label="Show password">
                                        <i class="ri-eye-line"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="ri-lock-check-line"></i></span>
                                    <input type="password" name="confirm_password" id="confirm_password"
                                        class="form-control" placeholder="Confirm password" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="batch" class="form-label">Assigned batch</label>
                                <select name="batch" id="batch" class="form-select" required>
                                    <option value="">Select assigned batch</option>
                                    <?php
                                    $batches = mysqli_query($conc, "SELECT id,batch_name FROM batches ORDER BY batch_name ASC");
                                    while ($row = mysqli_fetch_assoc($batches)) {
                                        echo "<option value='" . htmlspecialchars($row['id']) . "'>" . htmlspecialchars($row['batch_name']) . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="security_code" class="form-label">Security code</label>
                                <div class="input-group has-toggle">
                                    <span class="input-group-text"><i class="ri-shield-keyhole-line"></i></span>
                                    <input type="password" name="security_code" id="security_code" class="form-control"
                                        placeholder="Admin security code" required>
                                    <button class="btn password-toggle" type="button" id="toggleSecurityCode"
                                        aria-label="Show security code">
                                        <i class="ri-eye-line"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="security-note mt-3">
                            <i class="ri-shield-check-line fs-5"></i>
                            <span>Teacher accounts require admin authorization before they can be created.</span>
                        </div>

                        <button type="submit" name="btnRegister" class="btn btn-main w-100 mt-4">
                            <i class="ri-user-add-line"></i> Register teacher
                        </button>
                    </form>
                </div>

                <div class="auth-links">
                    <a href="../index.php"><i class="ri-arrow-left-line me-1"></i> Homepage</a>
                    <a href="login.php"><i class="ri-login-circle-line me-1"></i> Sign in</a>
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bindToggle(buttonId, inputId, showLabel, hideLabel) {
            document.getElementById(buttonId).addEventListener('click', function () {
                const input = document.getElementById(inputId);
                const icon = this.querySelector('i');
                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';
                icon.className = isHidden ? 'ri-eye-off-line' : 'ri-eye-line';
                this.setAttribute('aria-label', isHidden ? hideLabel : showLabel);
            });
        }

        bindToggle('togglePassword', 'password', 'Show password', 'Hide password');
        bindToggle('toggleSecurityCode', 'security_code', 'Show security code', 'Hide security code');

        document.getElementById('registerForm').addEventListener('submit', function (e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match. Please try again.');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('name').focus();
        });
    </script>
</body>

</html>
