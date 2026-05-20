<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
$id = $_SESSION['student_id'];

$q = mysqli_query($conc, "
SELECT f.*, b.batch_name
FROM fees f
JOIN batches b ON b.id=f.batch_id
WHERE f.student_id=$id
ORDER BY f.payment_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>My Fees - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Student</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="profile.php"><i class="ri-user-3-line"></i> Profile</a>
        <a href="attendance.php"><i class="ri-checkbox-multiple-line"></i> Attendance</a>
        <a href="fees.php"><i class="ri-money-dollar-box-line"></i> Fees</a>
        <a href="../auth/logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">My Fee Details</span>
                <a href="dashboard.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to
                    Dashboard</a>
            </div>
        </nav>

        <div class="table-responsive">
            <table class="table table-striped searchable-table"
                data-search-placeholder="Search by batch, amount, date, status...">
                <thead>
                    <tr>
                        <th>Batch</th>
                        <th>Total Fees</th>
                        <th>Paid</th>
                        <th>Due</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                    <?php while ($r = mysqli_fetch_assoc($q)) { ?>
                        <tr>
                            <td><?= $r['batch_name'] ?></td>
                            <td>₹<?= $r['total_fees'] ?></td>
                            <td class="text-success">₹<?= $r['paid_amount'] ?></td>
                            <td class="text-danger">₹<?= $r['due_amount'] ?></td>
                            <td><?= $r['payment_date'] ?></td>
                            <td>
                                <?php if ($r['status'] == "Paid") { ?>
                                    <span class="badge bg-success">Paid</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Due</span>
                                <?php } ?>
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