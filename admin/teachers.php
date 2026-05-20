<?php
require("../includes/db.php");
require("../includes/auth_check_admin.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Manage Teachers - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Admin</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="students.php"><i class="ri-user-3-line"></i> Students</a>
        <a href="teachers.php" class="active"><i class="ri-user-2-line"></i> Teachers</a>
        <a href="batches.php"><i class="ri-group-line"></i> Batches</a>
        <a href="fees.php"><i class="ri-money-dollar-box-line"></i> Fees</a>
        <a href="attendance.php"><i class="ri-checkbox-multiple-line"></i> Attendance</a>
        <a href="reports.php"><i class="ri-file-chart-line"></i> Reports</a>
        <a href="logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">Manage Teachers</span>
                <a href="../auth/teacher_register.php" class="btn btn-primary ms-auto"><i class="ri-add-line"></i> Add
                    Teacher</a>
            </div>
        </nav>

        <div class="table-responsive">
            <table class="table table-striped searchable-table"
                data-search-placeholder="Search by teacher name, email, batch...">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Batch Assigned</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $teachers = mysqli_query($conc, "SELECT t.*, b.batch_name FROM teachers t LEFT JOIN batches b ON t.batch_assigned = b.id ORDER BY t.name");
                    while ($row = mysqli_fetch_assoc($teachers)) {
                        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['email']}</td>
        <td>" . (!empty($row['batch_name']) ? $row['batch_name'] : 'Not Assigned') . "</td>
        <td>
            <a href='edit_teacher.php?id={$row['id']}' class='btn btn-sm btn-edit'><i class='ri-edit-line'></i> Edit</a>
            <a href='?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Are you sure you want to delete this teacher?\")'><i class='ri-delete-bin-line'></i> Delete</a>
        </td>
    </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php
        // Handle delete
        if (isset($_GET['delete'])) {
            $id = $_GET['delete'];
            mysqli_query($conc, "DELETE FROM teachers WHERE id=$id");
            echo "<script>alert('Teacher deleted successfully!'); window.location='teachers.php';</script>";
        }
        ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/table-search.js"></script>
</body>

</html>
