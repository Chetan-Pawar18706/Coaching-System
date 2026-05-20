<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['save'])) {
    $sid = "STU" . rand(1000, 9999);
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $course = $_POST['course'];
    $batch = intval($_POST['batch']);
    $date = $_POST['date'];
    $pass = $_POST['password'];

    if ($batch <= 0) {
        echo "<script>alert('Please select a valid batch');window.location='add_student.php'</script>";
    } else {
        mysqli_query($conc, "INSERT INTO students
        (student_id,name,email,mobile,address,course,batch_id,join_date,password)
        VALUES
        ('$sid','$name','$email','$mobile','$address','$course',$batch,'$date','$pass')");
        echo "<script>alert('Student Added');window.location='students.php'</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Add Student - EduHub</title>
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
                <span class="navbar-brand">Add New Student</span>
                <a href="students.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to
                    Students</a>
            </div>
        </nav>

        <div class="form-container">
            <form method="post">
                <h2><i class="ri-user-add-line"></i> Add Student Details</h2>

                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="mobile" class="form-control" placeholder="Mobile" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="course" class="form-control" placeholder="Course" required>
                    </div>
                </div>

                <input type="text" name="address" class="form-control" placeholder="Address" required>

                <div class="row">
                    <div class="col-md-6">
                        <select name="batch" class="form-control searchable-select"
                            data-search-placeholder="Search batch..." required>
                            <option value="">Select Batch</option>
                            <?php
                            $b = mysqli_query($conc, "SELECT * FROM batches");
                            while ($r = mysqli_fetch_assoc($b)) {
                                echo "<option value='{$r['id']}'>{$r['batch_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="date" name="date" class="form-control" required>
                    </div>
                </div>

                <input type="password" name="password" class="form-control" placeholder="Password" required>

                <button name="save" class="btn btn-primary w-100 mt-3"><i class="ri-save-line"></i> Save
                    Student</button>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/select-search.js"></script>
</body>

</html>