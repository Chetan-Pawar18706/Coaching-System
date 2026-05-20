<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conc, "SELECT * FROM batches WHERE id=$id"));
$teachers = mysqli_query($conc, "SELECT name FROM teachers ORDER BY name");

if (isset($_POST['update'])) {
    $batch = $_POST['batch'];
    $course = $_POST['course'];
    $teacher = $_POST['teacher'];
    $start = $_POST['start'];
    $end = $_POST['end'];
    $time = $_POST['time'];
    $fees = $_POST['fees'];

    mysqli_query($conc, "UPDATE batches SET
    batch_name='$batch',
    course_name='$course',
    teacher_name='$teacher',
    start_date='$start',
    end_date='$end',
    class_timing='$time',
    fees_amount='$fees'
    WHERE id=$id");

    echo "<script>alert('Batch Updated');window.location='batches.php'</script>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Edit Batch - EduHub</title>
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
                <span class="navbar-brand">Edit Batch</span>
                <a href="batches.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to
                    Batches</a>
            </div>
        </nav>

        <div class="form-container">
            <form method="post">
                <h2><i class="ri-edit-line"></i> Edit Batch Details</h2>

                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="batch" class="form-control" placeholder="Batch Name"
                            value="<?= $data['batch_name'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="course" class="form-control" placeholder="Course Name"
                            value="<?= $data['course_name'] ?>" required>
                    </div>
                </div>

                <select name="teacher" class="form-control" required>
                    <option value="">Select Teacher</option>
                    <?php while ($teacherRow = mysqli_fetch_assoc($teachers)) {
                        $selected = ($teacherRow['name'] == $data['teacher_name']) ? 'selected' : '';
                        ?>
                        <option value="<?= htmlspecialchars($teacherRow['name']) ?>" <?= $selected ?>>
                            <?= htmlspecialchars($teacherRow['name']) ?></option>
                    <?php } ?>
                </select>

                <div class="row">
                    <div class="col-md-6">
                        <input type="date" name="start" class="form-control" value="<?= $data['start_date'] ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <input type="date" name="end" class="form-control" value="<?= $data['end_date'] ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="time" class="form-control" placeholder="Class Timing (e.g. 7-9 AM)"
                            value="<?= htmlspecialchars($data['class_timing']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <input type="number" name="fees" class="form-control" placeholder="Fees Amount"
                            value="<?= htmlspecialchars($data['fees_amount']) ?>" required>
                    </div>
                </div>

                <button name="update" class="btn btn-success w-100 mt-3"><i class="ri-save-line"></i> Update
                    Batch</button>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>