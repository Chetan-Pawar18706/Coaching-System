<?php
require("../includes/db.php");
require("../includes/auth_check_admin.php");

$attendance = mysqli_query($conc, "SELECT a.*, s.name as student_name, b.batch_name FROM attendance a
JOIN students s ON a.student_id=s.id
LEFT JOIN batches b ON a.batch_id=b.id
ORDER BY a.date DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Attendance Records - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Admin</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="students.php"><i class="ri-user-line"></i> Students</a>
        <a href="teachers.php"><i class="ri-user-2-line"></i> Teachers</a>
        <a href="batches.php"><i class="ri-group-line"></i> Batches</a>
        <a href="fees.php"><i class="ri-money-dollar-box-line"></i> Fees</a>
        <a href="attendance.php" class="active"><i class="ri-checkbox-multiple-line"></i> Attendance</a>
        <a href="reports.php"><i class="ri-file-chart-line"></i> Reports</a>
        <a href="logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">Attendance Records</span>
            </div>
        </nav>

        <div class="card">
            <div class="card-header">
                <h5><i class="ri-calendar-check-line"></i> All Attendance Records</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover searchable-table"
                        data-search-placeholder="Search by date, student name, batch, status...">
                        <thead class="table-dark">
                            <tr>
                                <th><i class="ri-calendar-line"></i> Date</th>
                                <th><i class="ri-user-line"></i> Student Name</th>
                                <th><i class="ri-group-line"></i> Batch</th>
                                <th><i class="ri-check-circle-line"></i> Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($attendance)) { ?>
                                <tr>
                                    <td><?php echo date('d M Y', strtotime($row['date'])); ?></td>
                                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['batch_name'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span
                                            class="badge <?php echo $row['status'] == 'Present' ? 'bg-success' : 'bg-danger'; ?>">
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
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/table-search.js"></script>
</body>

</html>