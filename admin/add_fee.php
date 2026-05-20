<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

if (isset($_POST['save'])) {
    $student = intval($_POST['student']);
    $batch = intval($_POST['batch']);
    $total = floatval($_POST['total']);
    $paid = floatval($_POST['paid']);
    $mode = mysqli_real_escape_string($conc, $_POST['mode']);
    $date = mysqli_real_escape_string($conc, $_POST['date']);

    $previousResult = mysqli_query($conc, "SELECT IFNULL(SUM(paid_amount), 0) AS total_paid FROM fees WHERE student_id=$student AND batch_id=$batch");
    $previousPaid = floatval(mysqli_fetch_assoc($previousResult)['total_paid']);

    $remainingAfter = max(0, $total - ($previousPaid + $paid));
    $status = ($remainingAfter <= 0) ? "Paid" : "Due";

    mysqli_query($conc, "INSERT INTO fees
    (student_id,batch_id,total_fees,paid_amount,due_amount,payment_date,payment_mode,status)
    VALUES
    ('$student','$batch','$total','$paid','$remainingAfter','$date','$mode','$status')");

    echo "<script>alert('Payment Recorded');window.location='fees.php'</script>";
}

$batchFees = [];
$studentBatches = [];
$paymentSummary = [];
$paymentQuery = mysqli_query($conc, "SELECT student_id, batch_id, SUM(paid_amount) AS total_paid FROM fees GROUP BY student_id, batch_id");
while ($row = mysqli_fetch_assoc($paymentQuery)) {
    $paymentSummary[$row['student_id']][$row['batch_id']] = floatval($row['total_paid']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Add Fee Payment - EduHub</title>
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
                <span class="navbar-brand">Add Fee Payment</span>
                <a href="fees.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to Fees</a>
            </div>
        </nav>

        <div class="form-container">
            <form method="post">
                <h2><i class="ri-money-dollar-box-line"></i> Record Fee Payment</h2>

                <div class="row">
                    <div class="col-md-6">
                        <select name="student" class="form-control searchable-select"
                            data-search-placeholder="Search student by name..." required>
                            <option value="">Select Student</option>
                            <?php
                            $s = mysqli_query($conc, "SELECT * FROM students");
                            while ($r = mysqli_fetch_assoc($s)) {
                                $studentBatches[$r['id']] = intval($r['batch_id']);
                                echo "<option value='{$r['id']}'>{$r['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <select name="batch" class="form-control searchable-select"
                            data-search-placeholder="Search batch..." required>
                            <option value="">Select Batch</option>
                            <?php
                            $b = mysqli_query($conc, "SELECT * FROM batches");
                            while ($r = mysqli_fetch_assoc($b)) {
                                $batchFees[$r['id']] = floatval($r['fees_amount']);
                                echo "<option value='{$r['id']}'>{$r['batch_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Fees</label>
                        <input type="number" step="0.01" min="0" name="total" class="form-control"
                            placeholder="Total Fees" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Paying Now</label>
                        <input type="number" step="0.01" min="0" name="paid" class="form-control"
                            placeholder="Amount Paying Now (editable)" value="0.00" required>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Paid Earlier</label>
                        <input type="number" step="0.01" name="already_paid" class="form-control"
                            placeholder="Paid Earlier (auto-fetched)" value="0.00" readonly tabindex="-1"
                            aria-readonly="true">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Remaining After Payment</label>
                        <input type="number" step="0.01" name="due" class="form-control"
                            placeholder="Remaining After Payment" value="0.00" readonly tabindex="-1"
                            aria-readonly="true">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <input type="text" name="status_display" class="form-control" placeholder="Payment Status"
                            value="Due" readonly tabindex="-1" aria-readonly="true">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <select name="mode" class="form-control" required>
                            <option value="">Payment Mode</option>
                            <option>Cash</option>
                            <option>UPI</option>
                            <option>Bank</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="date" name="date" class="form-control" required>
                    </div>
                </div>

                <button name="save" class="btn btn-primary w-100 mt-3"><i class="ri-save-line"></i> Save
                    Payment</button>
            </form>
        </div>

    </div>

    <script>
        const addTotal = document.querySelector('input[name="total"]');
        const addPaid = document.querySelector('input[name="paid"]');
        const addAlreadyPaid = document.querySelector('input[name="already_paid"]');
        const addDue = document.querySelector('input[name="due"]');
        const addStatus = document.querySelector('input[name="status_display"]');
        const studentSelect = document.querySelector('select[name="student"]');
        const batchSelect = document.querySelector('select[name="batch"]');
        const batchFees = <?= json_encode($batchFees) ?>;
        const studentBatches = <?= json_encode($studentBatches) ?>;
        const previousPayments = <?= json_encode($paymentSummary) ?>;

        function getPreviousPaid() {
            const student = studentSelect.value;
            const batch = batchSelect.value;
            if (student && batch && previousPayments[student] && previousPayments[student][batch]) {
                return parseFloat(previousPayments[student][batch]) || 0;
            }
            return 0;
        }

        function updateAddFee() {
            const selectedBatch = batchSelect.value;
            const total = parseFloat(addTotal.value) || 0;
            const paid = parseFloat(addPaid.value) || 0;
            const previousPaid = getPreviousPaid();
            const remaining = Math.max(0, total - previousPaid - paid);
            addAlreadyPaid.value = previousPaid.toFixed(2);
            addDue.value = remaining.toFixed(2);
            addStatus.value = remaining <= 0 ? 'Paid' : 'Due';
        }

        function updateTotalFromBatch() {
            const selectedBatch = batchSelect.value;
            if (selectedBatch && batchFees[selectedBatch] !== undefined) {
                addTotal.value = batchFees[selectedBatch].toFixed(2);
            }
            updateAddFee();
        }

        function updateBatchFromStudent() {
            const selectedStudent = studentSelect.value;
            if (selectedStudent && studentBatches[selectedStudent]) {
                batchSelect.value = studentBatches[selectedStudent];
            }
            updateTotalFromBatch();
        }

        studentSelect.addEventListener('change', updateBatchFromStudent);
        batchSelect.addEventListener('change', updateTotalFromBatch);
        addPaid.addEventListener('input', updateAddFee);
        addTotal.addEventListener('input', updateAddFee);
        updateAddFee();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/select-search.js"></script>
</body>

</html>