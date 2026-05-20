<?php
session_start();
if(!isset($_SESSION['teacher_id'])){
    header("Location: ../auth/login.php");
    exit();
}

require_once(__DIR__ . '/db.php');
require_once(__DIR__ . '/validate_teacher_batch.php');
?>
