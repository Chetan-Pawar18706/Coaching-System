<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_GET['del'])) {
    $id = (int) $_GET['del'];
    mysqli_query($conc, "DELETE FROM students WHERE id=$id");
    header("Location: students.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Manage Students - EduHub</title>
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
                <span class="navbar-brand">Manage Students</span>
                <a href="add_student.php" class="btn btn-primary ms-auto"><i class="ri-add-line"></i> Add Student</a>
            </div>
        </nav>

        <div class="table-responsive">
            <table class="table table-striped searchable-table"
                data-search-placeholder="Search by ID, name, email, mobile, course, status...">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Course</th>
                        <th>Batch</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>

                    <?php
                    $q = mysqli_query($conc, "
SELECT s.*, b.batch_name
FROM students s
LEFT JOIN batches b ON b.id=s.batch_id
");
                    while ($row = mysqli_fetch_assoc($q)) {
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= htmlspecialchars($row['mobile']) ?></td>
                            <td><?= htmlspecialchars($row['course']) ?></td>
                            <td><?= htmlspecialchars($row['batch_name'] ?: 'Not Assigned') ?></td>
                            <td><span
                                    class="badge bg-<?= $row['status'] == 'Active' ? 'success' : 'secondary' ?>"><?= htmlspecialchars($row['status']) ?></span>
                            </td>
                            <td>
                                <a class="btn btn-sm btn-edit" href="edit_student.php?id=<?= (int) $row['id'] ?>">
                                    <i class="ri-edit-line"></i> Edit
                                </a>
                                <a class="btn btn-sm btn-danger" href="?del=<?= $row['id'] ?>"
                                    onclick="return confirm('Delete student?')"><i class="ri-delete-bin-line"></i>
                                    Delete</a>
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
