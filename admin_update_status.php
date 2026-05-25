<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$enrollment_id = $_POST["enrollment_id"];
$status = $_POST["status"];

$stmt = $conn->prepare("
    UPDATE enrollments
    SET status = ?
    WHERE enrollment_id = ?
");

$stmt->bind_param("si", $status, $enrollment_id);
$stmt->execute();

header("Location: admin_dashboard.php");
exit();
?>