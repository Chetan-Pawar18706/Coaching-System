<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['save'])) {
    $batch = mysqli_real_escape_string($conc, trim($_POST['batch']));
    $course = mysqli_real_escape_string($conc, trim($_POST['course']));
    $teacher = mysqli_real_escape_string($conc, trim($_POST['teacher']));
    $start = mysqli_real_escape_string($conc, $_POST['start']);
    $end = mysqli_real_escape_string($conc, $_POST['end']);
    $time = mysqli_real_escape_string($conc, trim($_POST['time']));
    $fees = floatval($_POST['fees']);

    if (empty($batch) || empty($course) || empty($start) || empty($end) || $fees <= 0) {
        echo "<script>alert('Please fill all required fields');window.location='add_batch.php'</script>";
    } else {
        mysqli_query($conc, "INSERT INTO batches
        (batch_name,course_name,teacher_name,start_date,end_date,class_timing,fees_amount)
        VALUES
        ('$batch','$course','$teacher','$start','$end','$time',$fees)");
    }

    echo "<script>alert('Batch Created');window.location='batches.php'</script>";
}

$teachers = mysqli_query($conc, "SELECT name FROM teachers ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Add Batch - EduHub</title>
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
                <span class="navbar-brand">Add New Batch</span>
                <a href="batches.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to
                    Batches</a>
            </div>
        </nav>

        <div class="form-container">
            <form method="post">
                <h2><i class="ri-group-add-line"></i> Create New Batch</h2>

                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="batch" class="form-control" placeholder="Batch Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="course" class="form-control" placeholder="Course Name" required>
                    </div>
                </div>

                <select name="teacher" class="form-control" required>
                    <option value="">Select Teacher</option>
                    <?php while ($teacherRow = mysqli_fetch_assoc($teachers)) { ?>
                        <option value="<?= htmlspecialchars($teacherRow['name']) ?>">
                            <?= htmlspecialchars($teacherRow['name']) ?></option>
                    <?php } ?>
                </select>

                <div class="row">
                    <div class="col-md-6">
                        <input type="date" name="start" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <input type="date" name="end" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="time" class="form-control" placeholder="Class Timing (e.g. 7-9 AM)"
                            required>
                    </div>
                    <div class="col-md-6">
                        <input type="number" name="fees" class="form-control" placeholder="Fees Amount" required>
                    </div>
                </div>

                <button name="save" class="btn btn-primary w-100 mt-3"><i class="ri-save-line"></i> Save Batch</button>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>