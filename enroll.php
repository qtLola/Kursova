<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$courses = $conn->query("SELECT course_id, course_name, language, level, price FROM courses");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION["user_id"];
    $course_id = $_POST["course_id"];
    $enrollment_date = date("Y-m-d");
    $status = "pending";

    $sql = "INSERT INTO enrollments (user_id, course_id, enrollment_date, status)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiss", $user_id, $course_id, $enrollment_date, $status);

    if ($stmt->execute()) {
        $success = "Заявку на курс успішно залишено!";
    } else {
        $error = "Помилка при записі на курс.";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Запис на курс</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="form-box">
    <h2>Запис на курс</h2>

    <?php if(!empty($success)) echo "<p class='success'>$success</p>"; ?>
    <?php if(!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <select name="course_id" required>
            <option value="">Оберіть курс</option>

            <?php while($course = $courses->fetch_assoc()): ?>
                <option value="<?php echo $course["course_id"]; ?>">
                    <?php echo $course["course_name"] . " — " . $course["language"] . " — " . $course["level"] . " — " . $course["price"] . " грн"; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Залишити заявку</button>
    </form>

    <p><a href="dashboard.php">Повернутися в кабінет</a></p>
</div>

</body>
</html>