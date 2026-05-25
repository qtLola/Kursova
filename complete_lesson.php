<?php
session_start();
include "db.php";

if (!isset($_GET["id"])) {
    header("Location: dashboard.php");
    exit();
}

$enrollment_id = $_GET["id"];

$result = $conn->query("
SELECT 
    enrollments.lessons_completed,
    courses.total_lessons
FROM enrollments
JOIN courses ON enrollments.course_id = courses.course_id
WHERE enrollments.enrollment_id = $enrollment_id
");

$data = $result->fetch_assoc();

$completed = $data["lessons_completed"];
$total = $data["total_lessons"];

if ($completed < $total) {

    $new_completed = $completed + 1;

    $status = ($new_completed >= $total) ? 'completed' : 'active';

    $conn->query("
        UPDATE enrollments
        SET 
            lessons_completed = $new_completed,
            status = '$status'
        WHERE enrollment_id = $enrollment_id
    ");
}

header("Location: dashboard.php");
exit();
?>