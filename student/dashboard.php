<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
$id = $_SESSION['student_id'];

$student_query = mysqli_query($conc, "
SELECT s.name, s.student_id, b.batch_name
FROM students s
LEFT JOIN batches b ON b.id=s.batch_id
WHERE s.id=$id
");
$student = mysqli_fetch_assoc($student_query);

$total_attendance = mysqli_fetch_assoc(mysqli_query($conc, "SELECT COUNT(*) AS total FROM attendance WHERE student_id=$id"))['total'];
$present_days = mysqli_fetch_assoc(mysqli_query($conc, "SELECT COUNT(*) AS total FROM attendance WHERE student_id=$id AND status='Present'"))['total'];
$percent = ($total_attendance > 0) ? round(($present_days / $total_attendance) * 100) : 0;
$pending_fees = mysqli_fetch_assoc(mysqli_query($conc, "SELECT COUNT(*) AS total FROM fees WHERE student_id=$id AND status='Due'"))['total'];
$due_amount = mysqli_fetch_assoc(mysqli_query($conc, "SELECT IFNULL(SUM(due_amount), 0) AS total FROM fees WHERE student_id=$id AND status='Due'"))['total'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Student Dashboard - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Student</h3>
        <a href="dashboard.php" class="active"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="profile.php"><i class="ri-user-3-line"></i> Profile</a>
        <a href="attendance.php"><i class="ri-checkbox-multiple-line"></i> Attendance</a>
        <a href="fees.php"><i class="ri-money-dollar-box-line"></i> Fees</a>
        <a href="../auth/logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">Dashboard</span>
                <span class="text-muted"><?= htmlspecialchars($student['student_id']) ?></span>
            </div>
        </nav>

        <div class="dashboard-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1>Welcome, <?= htmlspecialchars($student['name']) ?></h1>
                    <p>Your attendance, fee status, and class links are ready here.</p>
                </div>
                <span class="dashboard-chip"><i class="ri-book-open-line"></i>
                    <?= htmlspecialchars($student['batch_name'] ?: 'Batch not assigned') ?></span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="stat-card stat-blue">
                    <div class="stat-top">
                        <p>Total Attendance</p><span class="stat-icon"><i class="ri-calendar-2-line"></i></span>
                    </div>
                    <h3><?= $total_attendance ?></h3>
                    <small class="text-muted">Marked class days</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card stat-green">
                    <div class="stat-top">
                        <p>Present Days</p><span class="stat-icon"><i class="ri-checkbox-circle-line"></i></span>
                    </div>
                    <h3><?= $present_days ?></h3>
                    <small class="text-muted">Days attended</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card stat-amber">
                    <div class="stat-top">
                        <p>Attendance</p><span class="stat-icon"><i class="ri-pie-chart-line"></i></span>
                    </div>
                    <h3><?= $percent ?>%</h3>
                    <small class="text-muted">Overall percentage</small>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stat-card stat-red">
                    <div class="stat-top">
                        <p>Pending Fees</p><span class="stat-icon"><i class="ri-wallet-3-line"></i></span>
                    </div>
                    <h3><?= $pending_fees ?></h3>
                    <small class="text-muted">&#8377;<?= number_format($due_amount, 2) ?> due</small>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-1">
            <div class="col-lg-6">
                <div class="dashboard-panel">
                    <h5><i class="ri-bar-chart-2-line text-success"></i> Attendance Progress</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Present percentage</span>
                        <strong><?= $percent ?>%</strong>
                    </div>
                    <div class="progress mb-3">
                        <div class="progress-bar" style="width: <?= $percent ?>%"></div>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span class="text-muted">Present</span>
                        <strong><?= $present_days ?> days</strong>
                    </div>
                    <div class="d-flex justify-content-between py-2">
                        <span class="text-muted">Absent</span>
                        <strong><?= max(0, $total_attendance - $present_days) ?> days</strong>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="dashboard-panel">
                    <h5><i class="ri-flashlight-line text-primary"></i> Quick Links</h5>
                    <div class="d-grid gap-3">
                        <a class="quick-action" href="profile.php"><i class="ri-user-settings-line"></i> Open
                            Profile</a>
                        <a class="quick-action" href="attendance.php"><i class="ri-checkbox-multiple-line"></i> View
                            Attendance</a>
                        <a class="quick-action" href="fees.php"><i class="ri-money-dollar-box-line"></i> Check Fees</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>