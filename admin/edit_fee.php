<?php
require("../includes/db.php");
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: ../auth/login.php");
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: fees.php");
    exit();
}

$feeQuery = mysqli_query($conc, "SELECT * FROM fees WHERE id=$id");
$fee = mysqli_fetch_assoc($feeQuery);
if (!$fee) {
    header("Location: fees.php");
    exit();
}

if (isset($_POST['update'])) {
    $student = intval($_POST['student']);
    $batch = intval($_POST['batch']);
    $total = floatval($_POST['total']);
    $payingNow = floatval($_POST['paid']);
    $mode = mysqli_real_escape_string($conc, $_POST['mode']);
    $date = mysqli_real_escape_string($conc, $_POST['date']);

    $previousResult = mysqli_query($conc, "SELECT IFNULL(SUM(paid_amount), 0) AS total_paid FROM fees WHERE student_id=$student AND batch_id=$batch AND id<>$id");
    $previousPaid = floatval(mysqli_fetch_assoc($previousResult)['total_paid']);
    $currentStoredPaid = ($student == intval($fee['student_id']) && $batch == intval($fee['batch_id'])) ? floatval($fee['paid_amount']) : 0;
    $updatedPaid = $currentStoredPaid + $payingNow;

    $due = max(0, $total - ($previousPaid + $updatedPaid));
    $status = ($due <= 0) ? "Paid" : "Due";

    mysqli_query($conc, "UPDATE fees SET student_id=$student, batch_id=$batch, total_fees=$total, paid_amount=$updatedPaid, due_amount=$due, payment_date='$date', payment_mode='$mode', status='$status' WHERE id=$id");

    echo "<script>alert('Payment updated successfully');window.location='fees.php'</script>";
    exit();
}

$batchFees = [];
$paymentSummary = [];
$paymentQuery = mysqli_query($conc, "SELECT student_id, batch_id, SUM(paid_amount) AS total_paid FROM fees WHERE id<>$id GROUP BY student_id, batch_id");
while ($row = mysqli_fetch_assoc($paymentQuery)) {
    $paymentSummary[$row['student_id']][$row['batch_id']] = floatval($row['total_paid']);
}

$previousPaidResult = mysqli_query($conc, "SELECT IFNULL(SUM(paid_amount), 0) AS total_paid FROM fees WHERE student_id={$fee['student_id']} AND batch_id={$fee['batch_id']} AND id<>$id");
$currentPreviousPaid = floatval(mysqli_fetch_assoc($previousPaidResult)['total_paid']) + floatval($fee['paid_amount']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="../favicon.svg">
    <title>Edit Fee Payment - EduHub</title>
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
                <span class="navbar-brand">Edit Fee Payment</span>
                <a href="fees.php" class="btn btn-secondary ms-auto"><i class="ri-arrow-left-line"></i> Back to Fees</a>
            </div>
        </nav>

        <div class="form-container">
            <form method="post">
                <h2><i class="ri-pencil-line"></i> Update Fee Payment</h2>

                <div class="row">
                    <div class="col-md-6">
                        <select name="student" class="form-control searchable-select"
                            data-search-placeholder="Search student by name..." required>
                            <option value="">Select Student</option>
                            <?php
                            $s = mysqli_query($conc, "SELECT * FROM students");
                            while ($r = mysqli_fetch_assoc($s)) {
                                $selected = ($r['id'] == $fee['student_id']) ? 'selected' : '';
                                echo "<option value='{$r['id']}' $selected>{$r['name']}</option>";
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
                                $selected = ($r['id'] == $fee['batch_id']) ? 'selected' : '';
                                echo "<option value='{$r['id']}' $selected>{$r['batch_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Total Fees</label>
                        <input type="number" step="0.01" min="0" name="total" class="form-control"
                            placeholder="Total Fees" value="<?= htmlspecialchars($fee['total_fees']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Paying Now</label>
                        <input type="number" step="0.01" min="0" name="paid" class="form-control"
                            placeholder="Paying Now (editable)" value="0.00" required>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Paid Earlier</label>
                        <input type="number" step="0.01" name="already_paid" class="form-control"
                            placeholder="Paid Earlier (auto-fetched)"
                            value="<?= htmlspecialchars(number_format($currentPreviousPaid, 2, '.', '')) ?>" readonly
                            tabindex="-1" aria-readonly="true">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Remaining After Payment</label>
                        <input type="number" step="0.01" name="due" class="form-control"
                            placeholder="Remaining After Payment"
                            value="<?= htmlspecialchars(number_format(max(0, $fee['total_fees'] - $currentPreviousPaid), 2, '.', '')) ?>"
                            readonly tabindex="-1" aria-readonly="true">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <input type="text" name="status_display" class="form-control" placeholder="Payment Status"
                            value="<?= htmlspecialchars($fee['status']) ?>" readonly tabindex="-1" aria-readonly="true">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <select name="mode" class="form-control" required>
                            <option value="">Payment Mode</option>
                            <option value="Cash" <?= $fee['payment_mode'] == 'Cash' ? 'selected' : '' ?>>Cash</option>
                            <option value="UPI" <?= $fee['payment_mode'] == 'UPI' ? 'selected' : '' ?>>UPI</option>
                            <option value="Bank" <?= $fee['payment_mode'] == 'Bank' ? 'selected' : '' ?>>Bank</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <input type="date" name="date" class="form-control"
                            value="<?= htmlspecialchars($fee['payment_date']) ?>" required>
                    </div>
                </div>

                <button name="update" class="btn btn-primary w-100 mt-3"><i class="ri-refresh-line"></i> Update
                    Payment</button>
            </form>
        </div>

    </div>

    <script>
        const editTotal = document.querySelector('input[name="total"]');
        const editPaid = document.querySelector('input[name="paid"]');
        const editAlreadyPaid = document.querySelector('input[name="already_paid"]');
        const editDue = document.querySelector('input[name="due"]');
        const editStatus = document.querySelector('input[name="status_display"]');
        const studentSelect = document.querySelector('select[name="student"]');
        const batchSelect = document.querySelector('select[name="batch"]');
        const batchFees = <?= json_encode($batchFees) ?>;
        const previousPayments = <?= json_encode($paymentSummary) ?>;
        const originalStudent = '<?= htmlspecialchars($fee['student_id'], ENT_QUOTES) ?>';
        const originalBatch = '<?= htmlspecialchars($fee['batch_id'], ENT_QUOTES) ?>';
        const originalPaid = <?= json_encode(floatval($fee['paid_amount'])) ?>;

        function getPreviousPaid() {
            const student = studentSelect.value;
            const batch = batchSelect.value;
            let previousPaid = 0;
            if (student && batch && previousPayments[student] && previousPayments[student][batch]) {
                previousPaid = parseFloat(previousPayments[student][batch]) || 0;
            }
            if (student === originalStudent && batch === originalBatch) {
                previousPaid += parseFloat(originalPaid) || 0;
            }
            return previousPaid;
        }

        function updateEditFee() {
            const total = parseFloat(editTotal.value) || 0;
            const paid = parseFloat(editPaid.value) || 0;
            const previousPaid = getPreviousPaid();
            const remaining = Math.max(0, total - previousPaid - paid);
            editAlreadyPaid.value = previousPaid.toFixed(2);
            editDue.value = remaining.toFixed(2);
            editStatus.value = remaining <= 0 ? 'Paid' : 'Due';
        }

        function updateTotalFromBatch() {
            const selectedBatch = batchSelect.value;
            if (selectedBatch && batchFees[selectedBatch] !== undefined) {
                editTotal.value = batchFees[selectedBatch].toFixed(2);
            }
            updateEditFee();
        }

        studentSelect.addEventListener('change', updateEditFee);
        batchSelect.addEventListener('change', updateTotalFromBatch);
        editPaid.addEventListener('input', updateEditFee);
        editTotal.addEventListener('input', updateEditFee);
        updateEditFee();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/select-search.js"></script>
</body>

</html>