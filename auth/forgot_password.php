<?php
require("../includes/db.php");
$msg = "";

if (isset($_POST['btnForgot'])) {
    $email = mysqli_real_escape_string($conc, trim($_POST['email']));
    $role = isset($_POST['role']) ? trim($_POST['role']) : '';
    $token = md5(rand());

    if ($role == "Admin") {
        $q = mysqli_query($conc, "SELECT * FROM admins WHERE username='$email'");
        if (mysqli_num_rows($q)) {
            mysqli_query($conc, "UPDATE admins SET reset_token='$token' WHERE username='$email'");
            $msg = "Reset Link: <a href='reset_password.php?token=$token&role=admin'>Click Here</a>";
        } else {
            $msg = "Admin not found!";
        }
    } elseif ($role == "Teacher") {
        $q = mysqli_query($conc, "SELECT * FROM teachers WHERE email='$email'");
        if (mysqli_num_rows($q)) {
            mysqli_query($conc, "UPDATE teachers SET reset_token='$token' WHERE email='$email'");
            $msg = "Reset Link: <a href='reset_password.php?token=$token&role=teacher'>Click Here</a>";
        } else {
            $msg = "Teacher not found!";
        }
    } elseif ($role == "Student") {
        $q = mysqli_query($conc, "SELECT * FROM students WHERE email='$email'");
        if (mysqli_num_rows($q)) {
            mysqli_query($conc, "UPDATE students SET reset_token='$token' WHERE email='$email'");
            $msg = "Reset Link: <a href='reset_password.php?token=$token&role=student'>Click Here</a>";
        } else {
            $msg = "Student not found!";
        }
    } else {
        $msg = "Please select a valid role.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Forgot Password - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="row w-100 justify-content-center">
            <div class="col-lg-5 col-md-6 col-sm-8">
                <!-- Forgot Password Card -->
                <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                    <!-- Card Header with Gradient -->
                    <div class="card-header bg-gradient-primary text-white text-center py-4 border-0">
                        <div class="mb-3">
                            <i class="ri-lock-password-line display-4 text-white"></i>
                        </div>
                        <h3 class="card-title mb-1 fw-bold">Forgot Password</h3>
                        <p class="mb-0 opacity-75">Reset your account password</p>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-4 p-md-5">
                        <form method="post" id="forgotForm">
                            <!-- Role Selection -->
                            <div class="mb-4">
                                <label for="role" class="form-label fw-semibold text-muted mb-2">
                                    <i class="ri-user-line me-2"></i>Select Your Role
                                </label>
                                <select name="role" id="role" class="form-select form-select-lg border-2" required>
                                    <option value="">Choose your role...</option>
                                    <option value="Admin">👨‍💼 Administrator</option>
                                    <option value="Teacher">👨‍🏫 Teacher</option>
                                    <option value="Student">🎓 Student</option>
                                </select>
                            </div>

                            <!-- Email/Username -->
                            <div class="mb-4">
                                <label for="email" class="form-label fw-semibold text-muted mb-2">
                                    <i class="ri-mail-line me-2"></i>Email / Username
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="ri-mail-line text-muted"></i>
                                    </span>
                                    <input type="text" name="email" id="email"
                                        class="form-control border-start-0 ps-0 border-2"
                                        placeholder="Enter your email or username" required>
                                </div>
                            </div>

                            <!-- Generate Link Button -->
                            <button type="submit" name="btnForgot" class="btn btn-primary w-100 btn-lg mb-3">
                                <i class="ri-mail-send-line me-2"></i>Generate Reset Link
                            </button>
                        </form>

                        <!-- Message Display -->
                        <?php if ($msg): ?>
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <i class="ri-information-line me-2"></i>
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

    <!-- Custom Styles for Forgot Password Page -->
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

        .form-select,
        .form-control {
            border-radius: 12px !important;
            border: 2px solid #e5e7eb !important;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-select:focus,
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
        // Auto-focus first input
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('role').focus();
        });
    </script>

</body>

</html>