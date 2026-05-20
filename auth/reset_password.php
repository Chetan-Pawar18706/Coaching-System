<?php
require("../includes/db.php");
$msg = "";

if (isset($_POST['btnReset'])) {
    $token = isset($_GET['token']) ? mysqli_real_escape_string($conc, trim($_GET['token'])) : '';
    $role = isset($_GET['role']) ? trim($_GET['role']) : '';
    $pass = trim($_POST['password']);

    if (empty($token) || empty($role) || empty($pass)) {
        $msg = "Invalid request. Please use the reset link sent to your account.";
    } else {
        $pass_safe = mysqli_real_escape_string($conc, $pass);
        if ($role == "admin") {
            $check = mysqli_query($conc, "SELECT * FROM admins WHERE reset_token='$token'");
            if (mysqli_num_rows($check)) {
                mysqli_query($conc, "UPDATE admins SET password='$pass_safe', reset_token=NULL WHERE reset_token='$token'");
                $msg = "Password reset successfully! <a href='login.php'>Login here</a>";
            } else {
                $msg = "Reset token is invalid or expired.";
            }
        } elseif ($role == "teacher") {
            $check = mysqli_query($conc, "SELECT * FROM teachers WHERE reset_token='$token'");
            if (mysqli_num_rows($check)) {
                mysqli_query($conc, "UPDATE teachers SET password='$pass_safe', reset_token=NULL WHERE reset_token='$token'");
                $msg = "Password reset successfully! <a href='login.php'>Login here</a>";
            } else {
                $msg = "Reset token is invalid or expired.";
            }
        } elseif ($role == "student") {
            $check = mysqli_query($conc, "SELECT * FROM students WHERE reset_token='$token'");
            if (mysqli_num_rows($check)) {
                mysqli_query($conc, "UPDATE students SET password='$pass_safe', reset_token=NULL WHERE reset_token='$token'");
                $msg = "Password reset successfully! <a href='login.php'>Login here</a>";
            } else {
                $msg = "Reset token is invalid or expired.";
            }
        } else {
            $msg = "Invalid reset role specified.";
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
    <title>Reset Password - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="row w-100 justify-content-center">
            <div class="col-lg-5 col-md-6 col-sm-8">
                <!-- Reset Password Card -->
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    <!-- Card Header with Gradient -->
                    <div class="card-header bg-gradient-primary text-white text-center py-4 border-0">
                        <div class="mb-3">
                            <i class="ri-key-line display-4 text-white"></i>
                        </div>
                        <h3 class="card-title mb-1 fw-bold">Reset Password</h3>
                        <p class="mb-0 opacity-75">Enter your new password</p>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-4 p-md-5">
                        <form method="post" id="resetForm">
                            <!-- New Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold text-muted mb-2">
                                    <i class="ri-lock-line me-2"></i>New Password
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="ri-lock-line text-muted"></i>
                                    </span>
                                    <input type="password" name="password" id="password"
                                        class="form-control border-start-0 ps-0 border-2"
                                        placeholder="Enter your new password" required>
                                    <button class="btn btn-outline-secondary border-start-0" type="button"
                                        id="togglePassword">
                                        <i class="ri-eye-line"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Reset Button -->
                            <button type="submit" name="btnReset" class="btn btn-primary w-100 btn-lg mb-3">
                                <i class="ri-refresh-line me-2"></i>Reset Password
                            </button>
                        </form>

                        <!-- Message Display -->
                        <?php if ($msg): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="ri-check-circle-line me-2"></i>
                                <?php echo $msg; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Card Footer -->
                    <div class="card-footer bg-light text-center py-3 border-0">
                        <a href="login.php" class="text-decoration-none fw-semibold"
                            style="color: var(--primary-color);">
                            <i class="ri-arrow-left-line me-1"></i>Back to Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles for Reset Password Page -->
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #10b981;
            --bg-gradient: linear-gradient(135deg, #e0f2fe 0%, #f0fdf4 100%);
        }

        body {
            background: var(--bg-gradient) !important;
            font-family: 'Inter', sans-serif;
        }

        .bg-gradient-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
        }

        .card {
            border: none !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
        }

        .form-control {
            border-radius: 12px !important;
            border: 2px solid #e5e7eb !important;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1) !important;
            background-color: #ffffff;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%) !important;
            border: none !important;
            border-radius: 12px !important;
            padding: 12px 24px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.3) !important;
        }

        .input-group-text {
            border-radius: 12px 0 0 12px !important;
            border: 2px solid #e5e7eb !important;
            background: #f9fafb !important;
        }

        .input-group .form-control {
            border-radius: 0 12px 12px 0 !important;
            border-left: none !important;
        }

        .input-group .btn {
            border-radius: 0 12px 12px 0 !important;
            border-left: none !important;
        }

        /* Password toggle animation */
        #togglePassword {
            border-radius: 0 12px 12px 0 !important;
            transition: all 0.3s ease;
        }

        #togglePassword:hover {
            background-color: #f3f4f6 !important;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container-fluid {
                padding: 20px !important;
            }

            .card-body {
                padding: 30px 20px !important;
            }

            .display-4 {
                font-size: 3rem !important;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Password toggle functionality
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'ri-eye-off-line';
            } else {
                passwordInput.type = 'password';
                icon.className = 'ri-eye-line';
            }
        });

        // Auto-focus password input
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('password').focus();
        });
    </script>

</body>

</html>