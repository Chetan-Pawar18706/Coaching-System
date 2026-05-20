<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Fee Management - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Admin</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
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
                <span class="navbar-brand">Fee Management</span>
                <a href="add_fee.php" class="btn btn-primary ms-auto"><i class="ri-add-line"></i> Add Payment</a>
            </div>
        </nav>

        <div class="table-responsive">
            <table class="table table-striped searchable-table"
                data-search-placeholder="Search by student, batch, amount, mode, date, status...">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Batch</th>
                        <th>Total Fees</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Mode</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $q = mysqli_query($conc, "
SELECT f.*, s.name AS student, b.batch_name AS batch
FROM fees f
JOIN students s ON s.id=f.student_id
JOIN batches b ON b.id=f.batch_id
ORDER BY f.id DESC
");

                    while ($r = mysqli_fetch_assoc($q)) {
                        ?>
                        <tr>
                            <td><?= $r['student'] ?></td>
                            <td><?= $r['batch'] ?></td>
                            <td>₹<?= $r['total_fees'] ?></td>
                            <td>₹<?= $r['paid_amount'] ?></td>
                            <td>₹<?= $r['due_amount'] ?></td>
                            <td><?= $r['payment_mode'] ?></td>
                            <td><?= $r['payment_date'] ?></td>
                            <td>
                                <?php if ($r['status'] == "Paid") { ?>
                                    <span class="badge bg-success">Paid</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Due</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="edit_fee.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-edit">
                                    <i class="ri-edit-line"></i> Edit
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/table-search.js"></script>
</body>

</html>
