<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION["user_id"];
    $course_id = $_POST["course_id"] ?? null;
    $rating = $_POST["rating"] ?? null;
    $comment = $_POST["comment"] ?? "";

    if (!$course_id || !$rating) {
        die("Review error: course_id або rating не передались.");
    }

    $stmt = $conn->prepare("
        INSERT INTO reviews (user_id, course_id, rating, comment, review_date)
        VALUES (?, ?, ?, ?, CURDATE())
    ");

    if (!$stmt) {
        die("Prepare error: " . $conn->error);
    }

    $stmt->bind_param("iiis", $user_id, $course_id, $rating, $comment);

    if (!$stmt->execute()) {
        die("Execute error: " . $stmt->error);
    }

    header("Location: dashboard.php?review=success");
    exit();
}

header("Location: dashboard.php");
exit();
?>