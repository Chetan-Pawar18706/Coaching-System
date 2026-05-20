<?php
require("../includes/db.php");
require("../includes/auth_check_teacher.php");
require("../includes/validate_teacher_batch.php");

$teacher_id = intval($_SESSION['teacher_id']);
$batch = intval($_SESSION['teacher_batch']);
$batch_name = $_SESSION['teacher_batch_name'] ?? ('Batch ' . $batch);

// Get filter parameters
$month = $_GET['month'] ?? date('Y-m');
$student_filter = isset($_GET['student']) ? intval($_GET['student']) : 0;

// Build query with filters
$query = "SELECT a.*, s.name as student_name, s.student_id FROM attendance a
JOIN students s ON a.student_id=s.id
WHERE a.batch_id=$batch AND s.batch_id=$batch";

if ($student_filter > 0) {
    $student_check = mysqli_query($conc, "SELECT id FROM students WHERE id=$student_filter AND batch_id=$batch");
    if ($student_check && mysqli_num_rows($student_check) > 0) {
        $query .= " AND a.student_id=$student_filter";
    } else {
        $student_filter = 0;
    }
}

$query .= " ORDER BY a.date DESC";
$attendance = mysqli_query($conc, $query);

// Get students for filter dropdown
$students = mysqli_query($conc, "SELECT id, name, student_id FROM students WHERE batch_id=$batch ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Attendance Report - EduHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css" rel="stylesheet" />
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

    <div class="sidebar">
        <h3>EduHub Teacher</h3>
        <a href="dashboard.php"><i class="ri-dashboard-line"></i> Dashboard</a>
        <a href="attendance.php"><i class="ri-checkbox-multiple-line"></i> Mark Attendance</a>
        <a href="attendance_report.php" class="active"><i class="ri-file-chart-line"></i> Attendance Report</a>
        <a href="logout.php"><i class="ri-logout-box-r-line"></i> Logout</a>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
            <div class="container-fluid">
                <span class="navbar-brand">Attendance Report</span>
                <div class="d-flex align-items-center">
                    <i class="ri-graduation-cap-line me-2 text-primary"></i>
                    <span class="text-muted"><?php echo htmlspecialchars($batch_name); ?></span>
                </div>
            </div>
        </nav>

        <!-- Filters -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="ri-filter-line"></i> Filter Records</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Month</label>
                        <input type="month" name="month" class="form-control" value="<?php echo $month; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Student</label>
                        <select name="student" class="form-select">
                            <option value="">All Students</option>
                            <?php while ($student = mysqli_fetch_assoc($students)): ?>
                                <option value="<?php echo $student['id']; ?>" <?php echo $student_filter == $student['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($student['name'] . ' (' . $student['student_id'] . ')'); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="ri-search-line me-1"></i>Filter
                        </button>
                        <a href="attendance_report.php" class="btn btn-outline-secondary">
                            <i class="ri-refresh-line me-1"></i>Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Attendance Records -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="ri-file-chart-line"></i> Attendance Records</h5>
                <div class="text-muted">
                    <?php echo mysqli_num_rows($attendance); ?> records found
                </div>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($attendance) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover searchable-table"
                            data-search-placeholder="Search by date, student name, ID, status...">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="ri-calendar-line"></i> Date</th>
                                    <th><i class="ri-user-line"></i> Student Name</th>
                                    <th><i class="ri-id-card-line"></i> Student ID</th>
                                    <th><i class="ri-check-circle-line"></i> Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($attendance)): ?>
                                    <tr>
                                        <td><?php echo date('l, d M Y', strtotime($row['date'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                        <td>
                                            <span
                                                class="badge <?php echo $row['status'] == 'Present' ? 'bg-success' : 'bg-danger'; ?> fs-6">
                                                <i
                                                    class="ri-<?php echo $row['status'] == 'Present' ? 'check' : 'close'; ?>-line"></i>
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary Statistics -->
                    <div class="mt-4">
                        <div class="row">
                            <?php
                            // Calculate statistics
                            $total_records = mysqli_num_rows($attendance);
                            $present_count = 0;
                            $absent_count = 0;

                            // Reset pointer and count
                            mysqli_data_seek($attendance, 0);
                            while ($row = mysqli_fetch_assoc($attendance)) {
                                if ($row['status'] == 'Present')
                                    $present_count++;
                                else
                                    $absent_count++;
                            }
                            $attendance_rate = $total_records > 0 ? round(($present_count / $total_records) * 100, 1) : 0;
                            ?>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="h4 text-primary mb-1"><?php echo $total_records; ?></div>
                                        <small class="text-muted">Total Records</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="h4 text-success mb-1"><?php echo $present_count; ?></div>
                                        <small class="text-muted">Present</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div class="h4 text-danger mb-1"><?php echo $absent_count; ?></div>
                                        <small class="text-muted">Absent</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card text-center">
                                    <div class="card-body">
                                        <div
                                            class="h4 <?php echo $attendance_rate >= 75 ? 'text-success' : ($attendance_rate >= 60 ? 'text-warning' : 'text-danger'); ?> mb-1">
                                            <?php echo $attendance_rate; ?>%
                                        </div>
                                        <small class="text-muted">Attendance Rate</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="ri-file-chart-line display-1 text-muted mb-3"></i>
                        <h5 class="text-muted">No attendance records found</h5>
                        <p class="text-muted">Try adjusting your filters or mark attendance first.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/table-search.js"></script>
</body>

</html>
