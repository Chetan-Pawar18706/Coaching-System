<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

$month = $_GET['month'] ?? date('Y-m');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Reports - EduHub</title>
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
                <span class="navbar-brand">Reports & Analytics</span>
            </div>
        </nav>

        <!-- MONTHLY INCOME -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="ri-calendar-line"></i> Monthly Income Report</h5>
            </div>
            <div class="card-body">
                <form method="get" class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <input type="month" name="month" class="form-control" value="<?= $month ?>">
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary"><i class="ri-search-line"></i> View</button>
                        </div>
                    </div>
                </form>

                <?php
                $income = mysqli_fetch_assoc(mysqli_query($conc, "
SELECT SUM(paid_amount) total
FROM fees
WHERE DATE_FORMAT(payment_date,'%Y-%m')='$month'
"));
                ?>

                <div class="alert alert-success">
                    <h4>Total Income: ₹<?= $income['total'] ?? 0 ?></h4>
                </div>
            </div>
        </div>

        <!-- PENDING FEES -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="ri-money-dollar-circle-line"></i> Pending Fees</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped searchable-table"
                        data-search-placeholder="Search pending fees by student, batch, amount...">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Batch</th>
                                <th>Total</th>
                                <th>Paid</th>
                                <th>Due</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $q = mysqli_query($conc, "
SELECT s.name,b.batch_name,f.total_fees,f.paid_amount,f.due_amount
FROM fees f
JOIN students s ON s.id=f.student_id
JOIN batches b ON b.id=f.batch_id
WHERE f.status='Due'
");

                            while ($r = mysqli_fetch_assoc($q)) {
                                ?>
                                <tr>
                                    <td><?= $r['name'] ?></td>
                                    <td><?= $r['batch_name'] ?></td>
                                    <td>₹<?= $r['total_fees'] ?></td>
                                    <td>₹<?= $r['paid_amount'] ?></td>
                                    <td>₹<?= $r['due_amount'] ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ATTENDANCE SUMMARY -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="ri-bar-chart-line"></i> Attendance Summary (Batch-wise)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped searchable-table"
                        data-search-placeholder="Search attendance summary by batch, records, percentage...">
                        <thead>
                            <tr>
                                <th>Batch</th>
                                <th>Total Records</th>
                                <th>Present</th>
                                <th>Percentage</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $q = mysqli_query($conc, "
SELECT b.batch_name,
COUNT(a.id) total,
SUM(a.status='Present') present
FROM attendance a
JOIN batches b ON b.id=a.batch_id
GROUP BY a.batch_id
");

                            while ($r = mysqli_fetch_assoc($q)) {
                                $percent = ($r['total'] > 0) ? round(($r['present'] / $r['total']) * 100) : 0;
                                ?>
                                <tr>
                                    <td><?= $r['batch_name'] ?></td>
                                    <td><?= $r['total'] ?></td>
                                    <td><?= $r['present'] ?></td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar bg-success" style="width: <?= $percent ?>%">
                                                <?= $percent ?>%</div>
                                        </div>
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