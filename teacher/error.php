<?php
// Security Error Pages for Teacher Module
// Shows appropriate error messages when teacher batch validation fails

require("../includes/db.php");
session_start();

$error = $_GET['error'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Access Error - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .error-container {
            background: white;
            border-radius: 12px;
            padding: 40px;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .error-icon {
            font-size: 80px;
            color: #ef4444;
            margin-bottom: 20px;
        }
        .error-title {
            color: #132238;
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 15px;
        }
        .error-message {
            color: #667085;
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .btn-home {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-weight: 700;
        }
        .btn-home:hover {
            background: linear-gradient(135deg, #5568d3 0%, #6a3d92 100%);
            color: white;
        }
    </style>
</head>
<body>
    <div class="error-container">
        <div class="error-icon">
            <i class="ri-error-warning-line"></i>
        </div>
        <div class="error-title">
            <?php
            if ($error === 'no_batch_assigned') {
                echo 'No Batch Assigned';
            } elseif ($error === 'invalid_batch') {
                echo 'Invalid Batch';
            } elseif ($error === 'invalid_teacher') {
                echo 'Teacher Not Found';
            } else {
                echo 'Access Denied';
            }
            ?>
        </div>
        <div class="error-message">
            <?php
            if ($error === 'no_batch_assigned') {
                echo 'Your teacher account does not have a batch assigned. Please contact your administrator to assign a batch before you can access the system.';
            } elseif ($error === 'invalid_batch') {
                echo 'The batch assigned to your account is no longer available. Please contact your administrator for assistance.';
            } elseif ($error === 'invalid_teacher') {
                echo 'Your teacher account could not be found in the system.';
            } else {
                echo 'You do not have permission to access this resource.';
            }
            ?>
        </div>
        <a href="../auth/login.php" class="btn btn-home">
            <i class="ri-login-box-line me-2"></i> Back to Login
        </a>
    </div>
</body>
</html>
