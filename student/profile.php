<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
$id = $_SESSION['student_id'];

$stu = mysqli_fetch_assoc(mysqli_query($conc, "
SELECT s.*, b.batch_name, b.course_name
FROM students s
LEFT JOIN batches b ON b.id = s.batch_id
WHERE s.id = $id
"));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>My Profile - EduHub</title>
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
                <span class="navbar-brand">My Profile</span>
                <a href="dashboard.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to
                    Dashboard</a>
            </div>
        </nav>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="ri-user-line"></i> Personal Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Student ID:</strong></div>
                            <div class="col-sm-8"><?= $stu['student_id'] ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Name:</strong></div>
                            <div class="col-sm-8"><?= $stu['name'] ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Email:</strong></div>
                            <div class="col-sm-8"><?= $stu['email'] ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Mobile:</strong></div>
                            <div class="col-sm-8"><?= $stu['mobile'] ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-4"><strong>Address:</strong></div>
                            <div class="col-sm-8"><?= $stu['address'] ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="ri-graduation-cap-line"></i> Academic Info</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-sm-5"><strong>Course:</strong></div>
                            <div class="col-sm-7"><?= $stu['course'] ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-5"><strong>Batch:</strong></div>
                            <div class="col-sm-7"><?= $stu['batch_name'] ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-5"><strong>Joining Date:</strong></div>
                            <div class="col-sm-7"><?= $stu['join_date'] ?></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-sm-5"><strong>Status:</strong></div>
                            <div class="col-sm-7">
                                <span
                                    class="badge bg-<?= $stu['status'] == 'Active' ? 'success' : 'secondary' ?>"><?= $stu['status'] ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>