<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

$total_students = mysqli_fetch_assoc(mysqli_query($conc, "SELECT COUNT(*) AS total FROM students"))['total'];
$total_batches = mysqli_fetch_assoc(mysqli_query($conc, "SELECT COUNT(*) AS total FROM batches"))['total'];
$monthly_income = mysqli_fetch_assoc(mysqli_query($conc, "
SELECT SUM(paid_amount) total
FROM fees
WHERE MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())
"))['total'] ?: 0;
$pending_fees = mysqli_fetch_assoc(mysqli_query($conc, "SELECT COUNT(*) AS total FROM fees WHERE status='Due'"))['total'];
$today_attendance = mysqli_fetch_assoc(mysqli_query($conc, "SELECT COUNT(*) AS total FROM attendance WHERE date=CURDATE()"))['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Admin Dashboard - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Admin</h3>
        <a href="dashboard.php" class="active"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="students.php"><i class="ri-user-3-line"></i> Students</a>
        <a href="teachers.php"><i class="ri-user-2-line"></i> Teachers</a>
        <a href="batches.php"><i class="ri-group-line"></i> Batches</a>
        <a href="fees.php"><i class="ri-money-dollar-box-line"></i> Fees</a>
        <a href="attendance.php"><i class="ri-checkbox-multiple-line"></i> Attendance</a>
        <a href="reports.php"><i class="ri-file-chart-line"></i> Reports</a>
        <a href="logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">Dashboard</span>
            </div>
        </nav>

        <div class="dashboard-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1>Admin Dashboard</h1>
                    <p>Students, batches, fees, and attendance overview in one place.</p>
                </div>
                <span class="dashboard-chip"><i class="ri-calendar-check-line"></i> Today: <?= date('d M Y') ?></span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="stat-card stat-blue">
                    <div class="stat-top">
                        <p>Total Students</p><span class="stat-icon"><i class="ri-user-3-line"></i></span>
                    </div>
                    <h3><?= $total_students ?></h3>
                    <small class="text-muted">All registered learners</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card stat-green">
                    <div class="stat-top">
                        <p>Total Batches</p><span class="stat-icon"><i class="ri-group-line"></i></span>
                    </div>
                    <h3><?= $total_batches ?></h3>
                    <small class="text-muted">Active class groups</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card stat-amber">
                    <div class="stat-top">
                        <p>Monthly Income</p><span class="stat-icon"><i class="ri-money-rupee-circle-line"></i></span>
                    </div>
                    <h3>&#8377;<?= number_format($monthly_income, 2) ?></h3>
                    <small class="text-muted">Collected this month</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card stat-red">
                    <div class="stat-top">
                        <p>Pending Fees</p><span class="stat-icon"><i class="ri-alarm-warning-line"></i></span>
                    </div>
                    <h3><?= $pending_fees ?></h3>
                    <small class="text-muted">Payment records due</small>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-7">
                <div class="dashboard-panel">
                    <h5><i class="ri-flashlight-line text-primary"></i> Quick Actions</h5>
                    <div class="row g-3">
                        <div class="col-md-6"><a class="quick-action" href="add_student.php"><i
                                    class="ri-user-add-line"></i> Add Student</a></div>
                        <div class="col-md-6"><a class="quick-action" href="add_fee.php"><i
                                    class="ri-wallet-3-line"></i> Record Payment</a></div>
                        <div class="col-md-6"><a class="quick-action" href="attendance.php"><i
                                    class="ri-checkbox-multiple-line"></i> View Attendance</a></div>
                        <div class="col-md-6"><a class="quick-action" href="reports.php"><i
                                    class="ri-file-chart-line"></i> Open Reports</a></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="dashboard-panel">
                    <h5><i class="ri-pulse-line text-success"></i> Today's Activity</h5>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Attendance entries</span>
                        <strong><?= $today_attendance ?></strong>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Pending fee records</span>
                        <strong><?= $pending_fees ?></strong>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Monthly collection</span>
                        <strong>&#8377;<?= number_format($monthly_income, 2) ?></strong>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>