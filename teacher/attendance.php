<?php
require("../includes/db.php");
require("../includes/auth_check_teacher.php");
require("../includes/validate_teacher_batch.php");

$teacher_id = intval($_SESSION['teacher_id']);
$batch = intval($_SESSION['teacher_batch']);
$batch_name = $_SESSION['teacher_batch_name'] ?? ('Batch ' . $batch);

// Handle form submit
if (isset($_POST['btnAttendance'])) {
    if ($batch <= 0) {
        $msg = "<i class='ri-error-warning-line me-2'></i>Error: No batch assigned. Contact administrator.";
        $msg_class = "alert-danger";
    } else {
        $marked_count = 0;

        foreach (($_POST['status'] ?? []) as $student_id => $status) {
            $student_id = intval($student_id);
            $status = in_array($status, ['Present', 'Absent']) ? $status : 'Absent';
            $date = date('Y-m-d');

            $student_check = mysqli_query($conc, "SELECT id FROM students WHERE id=$student_id AND batch_id=$batch");
            if (!$student_check || mysqli_num_rows($student_check) == 0) {
                continue;
            }

            // Check if attendance already marked
            $check = mysqli_query($conc, "SELECT id FROM attendance WHERE student_id=$student_id AND batch_id=$batch AND date='$date'");
            if (mysqli_num_rows($check) == 0) {
                mysqli_query($conc, "INSERT INTO attendance(student_id,batch_id,teacher_id,date,status) VALUES($student_id,$batch,$teacher_id,'$date','$status')");
                $marked_count++;
            }
        }
        $msg = "<i class='ri-check-circle-line me-2'></i>Attendance marked successfully for $marked_count student(s).";
        $msg_class = "alert-success";
    }
}

// Get students in assigned batch only
$students = mysqli_query($conc, "SELECT * FROM students WHERE batch_id=$batch ORDER BY name");
$student_count = $students ? mysqli_num_rows($students) : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Mark Attendance - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Teacher</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="attendance.php" class="active"><i class="ri-checkbox-multiple-line"></i> Mark Attendance</a>
        <a href="attendance_report.php"><i class="ri-file-chart-line"></i> Attendance Report</a>
        <a href="logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">Mark Attendance</span>
                <div class="d-flex align-items-center">
                    <i class="ri-calendar-check-line me-2 text-primary"></i>
                    <span class="text-muted"><?php echo date('l, d F Y'); ?> -
                        <?php echo htmlspecialchars($batch_name); ?></span>
                </div>
            </div>
        </nav>

        <?php if (isset($msg)): ?>
            <div class="alert <?php echo $msg_class; ?> alert-dismissible fade show" role="alert">
                <?php echo $msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5><i class="ri-checkbox-multiple-line"></i> Mark Daily Attendance</h5>
                <p class="mb-0 text-muted">Select attendance status for each student in your batch</p>
            </div>
            <div class="card-body">
                <?php if ($student_count > 0): ?>
                    <form method="post" id="attendanceForm">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover searchable-table"
                                data-search-placeholder="Search student by name, ID, email...">
                                <thead class="table-dark">
                                    <tr>
                                        <th><i class="ri-user-line"></i> Student Name</th>
                                        <th><i class="ri-mail-line"></i> Email</th>
                                        <th class="text-center"><i class="ri-check-circle-line text-success"></i> Present
                                        </th>
                                        <th class="text-center"><i class="ri-close-circle-line text-danger"></i> Absent</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($students)): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-circle me-3">
                                                        <?php echo strtoupper(substr($row['name'], 0, 1)); ?>
                                                    </div>
                                                    <div>
                                                        <strong><?php echo htmlspecialchars($row['name']); ?></strong>
                                                        <br><small class="text-muted">ID:
                                                            <?php echo htmlspecialchars($row['student_id']); ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                                            <td class="text-center">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                        name="status[<?php echo $row['id']; ?>]" value="Present" required>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio"
                                                        name="status[<?php echo $row['id']; ?>]" value="Absent">
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4 d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                <i class="ri-information-line me-1"></i>
                                <?php echo $student_count; ?> students in this batch
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-secondary me-2" onclick="selectAll('Present')">
                                    <i class="ri-check-double-line me-1"></i>Mark All Present
                                </button>
                                <button type="button" class="btn btn-outline-secondary me-3" onclick="selectAll('Absent')">
                                    <i class="ri-close-line me-1"></i>Mark All Absent
                                </button>
                                <button name="btnAttendance" class="btn btn-primary btn-lg">
                                    <i class="ri-save-line me-2"></i>Submit Attendance
                                </button>
                            </div>
                        </div>
                    </form>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="ri-user-line display-1 text-muted mb-3"></i>
                        <h5 class="text-muted">No students found</h5>
                        <p class="text-muted">There are no students assigned to your batch yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <style>
        .avatar-circle {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 16px;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/table-search.js"></script>

    <script>
        function selectAll(status) {
            const radios = document.querySelectorAll(`input[type="radio"][value="${status}"]`);
            radios.forEach(radio => radio.checked = true);
        }

        // Auto-select "Present" for all students on page load
        document.addEventListener('DOMContentLoaded', function () {
            const presentRadios = document.querySelectorAll('input[type="radio"][value="Present"]');
            presentRadios.forEach(radio => radio.checked = true);
        });
    </script>

</body>

</html>
