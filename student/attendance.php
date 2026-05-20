<?php
require("../includes/db.php");
require("../includes/auth_check_student.php");

$student_id = $_SESSION['student_id'];
$attendance = mysqli_query($conc, "SELECT * FROM attendance WHERE student_id='$student_id' ORDER BY date DESC");

// Calculate attendance statistics
$total_days = mysqli_num_rows($attendance);
$present_days = 0;
mysqli_data_seek($attendance, 0); // Reset pointer
while ($row = mysqli_fetch_assoc($attendance)) {
    if ($row['status'] == 'Present')
        $present_days++;
}
$percentage = $total_days > 0 ? round(($present_days / $total_days) * 100, 1) : 0;

// Reset pointer again for display
mysqli_data_seek($attendance, 0);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>My Attendance - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Student</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="profile.php"><i class="ri-user-3-line"></i> Profile</a>
        <a href="attendance.php" class="active"><i class="ri-checkbox-multiple-line"></i> Attendance</a>
        <a href="fees.php"><i class="ri-money-dollar-box-line"></i> Fees</a>
        <a href="../auth/logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">My Attendance</span>
                <a href="dashboard.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to
                    Dashboard</a>
            </div>
        </nav>

        <!-- Attendance Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-4 text-primary mb-2"><?php echo $total_days; ?></div>
                        <h6 class="text-muted">Total Days</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="display-4 text-success mb-2"><?php echo $present_days; ?></div>
                        <h6 class="text-muted">Present Days</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div
                            class="display-4 <?php echo $percentage >= 75 ? 'text-success' : ($percentage >= 60 ? 'text-warning' : 'text-danger'); ?> mb-2">
                            <?php echo $percentage; ?>%
                        </div>
                        <h6 class="text-muted">Attendance Rate</h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Records -->
        <div class="card">
            <div class="card-header">
                <h5><i class="ri-calendar-check-line"></i> Attendance Records</h5>
            </div>
            <div class="card-body">
                <?php if ($total_days > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover searchable-table"
                            data-search-placeholder="Search by date or status...">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="ri-calendar-line"></i> Date</th>
                                    <th><i class="ri-check-circle-line"></i> Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($attendance)) { ?>
                                    <tr>
                                        <td><?php echo date('l, d M Y', strtotime($row['date'])); ?></td>
                                        <td>
                                            <span
                                                class="badge <?php echo $row['status'] == 'Present' ? 'bg-success' : 'bg-danger'; ?> fs-6">
                                                <i
                                                    class="ri-<?php echo $row['status'] == 'Present' ? 'check' : 'close'; ?>-line"></i>
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="ri-calendar-line display-1 text-muted mb-3"></i>
                        <h5 class="text-muted">No attendance records found</h5>
                        <p class="text-muted">Your attendance records will appear here once they are added by your teacher.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/table-search.js"></script>
</body>

</html>