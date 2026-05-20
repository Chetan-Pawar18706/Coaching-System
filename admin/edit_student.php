<?php
require("../includes/db.php");
require("../includes/auth_check_admin.php");

$msg = "";
$id = $_GET['id'] ?? 0;

// Fetch student data
$student = mysqli_fetch_assoc(mysqli_query($conc, "SELECT * FROM students WHERE id=$id"));
if (!$student) {
    header("Location: students.php");
    exit();
}

// Fetch batches for dropdown
$batches = mysqli_query($conc, "SELECT * FROM batches ORDER BY batch_name");

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $course = $_POST['course'];
    $batch = intval($_POST['batch']);
    $status = $_POST['status'];

    if ($batch <= 0) {
        $msg = "<div class='alert alert-danger'><i class='ri-error-warning-line'></i> Please select a valid batch!</div>";
    } else {
        mysqli_query($conc, "UPDATE students SET
            name='$name',
            email='$email',
            mobile='$mobile',
            address='$address',
            course='$course',
            batch_id=$batch,
            status='$status'
            WHERE id=$id");
        $msg = "<div class='alert alert-success'><i class='ri-check-circle-line'></i> Student updated successfully!</div>";
        $student = mysqli_fetch_assoc(mysqli_query($conc, "SELECT * FROM students WHERE id=$id"));
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Edit Student - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Admin</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="students.php" class="active"><i class="ri-user-line"></i> Students</a>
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
                <span class="navbar-brand">Edit Student</span>
                <a href="students.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to
                    Students</a>
            </div>
        </nav>

        <?php echo $msg; ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="ri-edit-line"></i> Edit Student Information</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Student ID</label>
                                    <input type="text" class="form-control"
                                        value="<?php echo htmlspecialchars($student['student_id']); ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="<?php echo htmlspecialchars($student['name']); ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        value="<?php echo htmlspecialchars($student['email']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Mobile</label>
                                    <input type="text" name="mobile" class="form-control"
                                        value="<?php echo htmlspecialchars($student['mobile']); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="3"
                                    required><?php echo htmlspecialchars($student['address']); ?></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Course</label>
                                    <input type="text" name="course" class="form-control"
                                        value="<?php echo htmlspecialchars($student['course']); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Batch</label>
                                    <select name="batch" class="form-select" required>
                                        <option value="">Select Batch</option>
                                        <?php while ($batch = mysqli_fetch_assoc($batches)) { ?>
                                            <option value="<?php echo $batch['id']; ?>" <?php echo $student['batch_id'] == $batch['id'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($batch['batch_name']); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="Active" <?php echo $student['status'] == 'Active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?php echo $student['status'] == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>

                            <button type="submit" name="update" class="btn btn-primary">
                                <i class="ri-save-line"></i> Update Student
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h6><i class="ri-information-line"></i> Student Details</h6>
                    </div>
                    <div class="card-body">
                        <p><strong>Join Date:</strong> <?php echo date('d M Y', strtotime($student['join_date'])); ?>
                        </p>
                        <p><strong>Status:</strong>
                            <span
                                class="badge <?php echo $student['status'] == 'Active' ? 'bg-success' : 'bg-secondary'; ?>">
                                <?php echo $student['status']; ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>