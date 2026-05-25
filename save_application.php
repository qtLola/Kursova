<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user_id = $_SESSION["user_id"];
    $course_id = $_POST["course_id"];
    $schedule_id = $_POST["schedule_id"];

    // Перевірка: чи не записаний вже користувач на цей курс
    $checkDuplicate = $conn->prepare("
        SELECT enrollment_id 
        FROM enrollments 
        WHERE user_id = ? 
        AND course_id = ? 
        AND status = 'active'
    ");
    $checkDuplicate->bind_param("ii", $user_id, $course_id);
    $checkDuplicate->execute();
    $duplicateResult = $checkDuplicate->get_result();

    if ($duplicateResult->num_rows > 0) {
        header("Location: courses.php?already=1");
        exit();
    }

    // Перевірка: максимум 5 студентів у конкретній групі
    $checkSeats = $conn->prepare("
        SELECT COUNT(*) AS total 
        FROM enrollments 
        WHERE schedule_id = ? 
        AND status = 'active'
    ");
    $checkSeats->bind_param("i", $schedule_id);
    $checkSeats->execute();
    $seatsResult = $checkSeats->get_result()->fetch_assoc();

    if ($seatsResult["total"] >= 5) {
        header("Location: courses.php?full=1");
        exit();
    }

    // Перевірка: чи ця група реально належить до цього курсу
    $checkSchedule = $conn->prepare("
        SELECT schedule_id 
        FROM schedule 
        WHERE schedule_id = ? 
        AND course_id = ?
    ");
    $checkSchedule->bind_param("ii", $schedule_id, $course_id);
    $checkSchedule->execute();
    $scheduleResult = $checkSchedule->get_result();

    if ($scheduleResult->num_rows == 0) {
        header("Location: courses.php?error=group");
        exit();
    }

    // Запис на курс і конкретну групу
    $stmt = $conn->prepare("
        INSERT INTO enrollments 
        (user_id, course_id, schedule_id, enrollment_date, status, lessons_completed) 
        VALUES (?, ?, ?, CURDATE(), 'active', 0)
    ");

    $stmt->bind_param("iii", $user_id, $course_id, $schedule_id);

    if ($stmt->execute()) {
        header("Location: dashboard.php?enrolled=1");
        exit();
    } else {
        echo "Помилка: " . $conn->error;
    }
}
?>