<?php
require("../includes/db.php");
require("../includes/auth_check_admin.php");

$msg = "";
$id = $_GET['id'] ?? 0;

// Fetch teacher data
$teacher = mysqli_fetch_assoc(mysqli_query($conc, "SELECT * FROM teachers WHERE id=$id"));
if (!$teacher) {
    header("Location: teachers.php");
    exit();
}

// Fetch batches for dropdown
$batches = mysqli_query($conc, "SELECT * FROM batches ORDER BY batch_name");

if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conc, $_POST['name']);
    $email = mysqli_real_escape_string($conc, $_POST['email']);
    $password = !empty($_POST['password']) ? $_POST['password'] : $teacher['password'];
    $batch = intval($_POST['batch']);

    // Check if email already exists (excluding current teacher)
    $check = mysqli_query($conc, "SELECT * FROM teachers WHERE email='$email' AND id != $id");
    if (mysqli_num_rows($check) > 0) {
        $msg = "<div class='alert alert-danger'><i class='ri-error-warning-line'></i> Email already exists!</div>";
    } elseif ($batch <= 0) {
        $msg = "<div class='alert alert-danger'><i class='ri-error-warning-line'></i> Please select a valid batch!</div>";
    } else {
        mysqli_query($conc, "UPDATE teachers SET
            name='$name',
            email='$email',
            password='$password',
            batch_assigned=$batch
            WHERE id=$id");

        $msg = "<div class='alert alert-success'><i class='ri-check-circle-line'></i> Teacher updated successfully!</div>";
        // Refresh teacher data
        $teacher = mysqli_fetch_assoc(mysqli_query($conc, "SELECT * FROM teachers WHERE id=$id"));
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Edit Teacher - EduHub</title>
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
                <span class="navbar-brand">Edit Teacher</span>
                <a href="teachers.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to
                    Teachers</a>
            </div>
        </nav>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="ri-edit-line"></i> Edit Teacher Details</h5>
                    </div>
                    <div class="card-body">
                        <?php echo $msg; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" class="form-control"
                                    value="<?php echo $teacher['name']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control"
                                    value="<?php echo $teacher['email']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password <small class="text-muted">(Leave blank to keep
                                        current password)</small></label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Enter new password (optional)">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Assigned Batch</label>
                                <select name="batch" class="form-control" required>
                                    <option value="">Select Batch</option>
                                    <?php
                                    while ($batch = mysqli_fetch_assoc($batches)) {
                                        $selected = ($batch['id'] == $teacher['batch_assigned']) ? 'selected' : '';
                                        echo "<option value='{$batch['id']}' $selected>{$batch['batch_name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <button type="submit" name="update" class="btn btn-primary">
                                <i class="ri-save-line"></i> Update Teacher
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>

</html>