<?php
require("../includes/db.php");
require("../includes/auth_check_teacher.php");

$teacher_id = intval($_SESSION['teacher_id']);
$teacher_query = mysqli_query($conc, "
SELECT t.name, t.batch_assigned, b.batch_name
FROM teachers t
LEFT JOIN batches b ON b.id=t.batch_assigned
WHERE t.id=$teacher_id
");
$teacher = mysqli_fetch_assoc($teacher_query);
$batch = intval($teacher['batch_assigned']);
if ($batch <= 0) {
    die('Error: Teacher has no valid batch assigned. Contact administrator.');
}
$batch_name = $teacher['batch_name'] ?: 'Batch ' . $batch;

$total_students = mysqli_num_rows(mysqli_query($conc, "SELECT * FROM students WHERE batch_id=$batch"));
$attendance_today = mysqli_num_rows(mysqli_query($conc, "SELECT * FROM attendance WHERE batch_id=$batch AND date='" . date('Y-m-d') . "'"));
$present_today = mysqli_num_rows(mysqli_query($conc, "SELECT * FROM attendance WHERE batch_id=$batch AND date='" . date('Y-m-d') . "' AND status='Present'"));
$absent_today = max(0, $attendance_today - $present_today);
$present_percent = ($attendance_today > 0) ? round(($present_today / $attendance_today) * 100, 1) : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Teacher Dashboard - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Teacher</h3>
        <a href="dashboard.php" class="active"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="attendance.php"><i class="ri-checkbox-multiple-line"></i> Mark Attendance</a>
        <a href="attendance_report.php"><i class="ri-file-chart-line"></i> Attendance Report</a>
        <a href="logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">Teacher Dashboard</span>
                <div class="d-flex align-items-center">
                    <i class="ri-graduation-cap-line me-2 text-primary"></i>
                    <span class="text-muted"><?= htmlspecialchars($batch_name) ?></span>
                </div>
            </div>
        </nav>

        <div class="dashboard-hero">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1>Welcome, <?= htmlspecialchars($teacher['name']) ?></h1>
                    <p>Track your batch attendance and open daily classroom tasks quickly.</p>
                </div>
                <span class="dashboard-chip"><i class="ri-group-line"></i> <?= htmlspecialchars($batch_name) ?></span>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card stat-blue">
                    <div class="stat-top">
                        <p>Total Students</p><span class="stat-icon"><i class="ri-user-3-line"></i></span>
                    </div>
                    <h3><?= $total_students ?></h3>
                    <small class="text-muted">Students in your batch</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card stat-amber">
                    <div class="stat-top">
                        <p>Marked Today</p><span class="stat-icon"><i class="ri-calendar-check-line"></i></span>
                    </div>
                    <h3><?= $attendance_today ?></h3>
                    <small class="text-muted">Attendance entries</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card stat-green">
                    <div class="stat-top">
                        <p>Present Today</p><span class="stat-icon"><i class="ri-checkbox-circle-line"></i></span>
                    </div>
                    <h3><?= $present_today ?></h3>
                    <small class="text-muted"><?= $present_percent ?>% present rate</small>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="dashboard-panel">
                    <h5><i class="ri-flashlight-line text-primary"></i> Quick Actions</h5>
                    <div class="d-grid gap-3">
                        <a href="attendance.php" class="quick-action"><i class="ri-add-circle-line"></i> Mark Today's
                            Attendance</a>
                        <a href="attendance_report.php" class="quick-action"><i class="ri-file-chart-line"></i> View
                            Attendance Reports</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="dashboard-panel">
                    <h5><i class="ri-information-line text-success"></i> Today's Summary</h5>
                    <?php if ($attendance_today > 0): ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Present rate</span>
                                <strong><?= $present_percent ?>%</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-success" style="width: <?= $present_percent ?>%"></div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span class="text-muted">Present</span>
                            <strong><?= $present_today ?> students</strong>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">Absent</span>
                            <strong><?= $absent_today ?> students</strong>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="ri-calendar-line display-5 text-muted"></i>
                            <p class="text-muted mb-0 mt-2">No attendance marked yet for today.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>