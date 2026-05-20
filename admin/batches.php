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
    <title>Manage Batches - EduHub</title>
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
                <span class="navbar-brand">Manage Batches</span>
                <a href="add_batch.php" class="btn btn-primary ms-auto"><i class="ri-add-line"></i> Add Batch</a>
            </div>
        </nav>

        <div class="table-responsive">
            <table class="table table-striped searchable-table"
                data-search-placeholder="Search by batch, course, teacher, timing, fees...">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Batch Name</th>
                        <th>Course</th>
                        <th>Teacher</th>
                        <th>Timing</th>
                        <th>Fees</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $q = mysqli_query($conc, "SELECT * FROM batches");
                    while ($row = mysqli_fetch_assoc($q)) {
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['batch_name'] ?></td>
                            <td><?= $row['course_name'] ?></td>
                            <td><?= $row['teacher_name'] ?></td>
                            <td><?= $row['class_timing'] ?></td>
                            <td>₹<?= $row['fees_amount'] ?></td>
                            <td>
                                <a class="btn btn-sm btn-edit me-2" href="edit_batch.php?id=<?= $row['id'] ?>"><i
                                        class="ri-edit-line"></i> Edit</a>
                                <a class="btn btn-sm btn-danger" href="?del=<?= $row['id'] ?>"
                                    onclick="return confirm('Delete batch?')"><i class="ri-delete-bin-line"></i> Delete</a>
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

<?php
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    mysqli_query($conc, "DELETE FROM batches WHERE id=$id");
    echo "<script>window.location='batches.php'</script>";
}
?>
