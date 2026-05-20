<?php
/**
 * Teacher Batch Validation Helper
 * Ensures teacher has a valid batch before accessing student data
 * Prevents data leakage if batch assignment is missing or invalid
 */

if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$teacher_id = intval($_SESSION['teacher_id']);

// Fetch teacher's batch assignment
$teacher_query = mysqli_query($conc, "
    SELECT t.id, t.name, t.batch_assigned, b.id as batch_id, b.batch_name
    FROM teachers t
    LEFT JOIN batches b ON b.id = t.batch_assigned
    WHERE t.id = $teacher_id
");

if (!$teacher_query || mysqli_num_rows($teacher_query) == 0) {
    session_destroy();
    header("Location: ../auth/login.php?error=invalid_teacher");
    exit();
}

$teacher = mysqli_fetch_assoc($teacher_query);

// Validate batch assignment
$batch = intval($teacher['batch_assigned']);
if ($batch <= 0 || !$teacher['batch_id']) {
    session_destroy();
    header("Location: ../auth/login.php?error=no_batch_assigned");
    exit();
}

// Validate batch exists in database
$batch_check = mysqli_query($conc, "SELECT id FROM batches WHERE id = $batch");
if (!$batch_check || mysqli_num_rows($batch_check) == 0) {
    session_destroy();
    header("Location: ../auth/login.php?error=invalid_batch");
    exit();
}

// Store batch info in session for use in pages
$_SESSION['teacher_batch'] = $batch;
$_SESSION['teacher_batch_name'] = $teacher['batch_name'];
$_SESSION['teacher_name'] = $teacher['name'];
?>
