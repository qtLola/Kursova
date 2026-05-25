<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$enrollment_id = $_GET["id"] ?? null;

if (!$enrollment_id) {
    header("Location: dashboard.php");
    exit();
}

$result = $conn->prepare("
SELECT 
    enrollments.enrollment_id,
    enrollments.user_id,
    enrollments.course_id,
    courses.course_name,
    courses.price
FROM enrollments
JOIN courses ON enrollments.course_id = courses.course_id
WHERE enrollments.enrollment_id = ?
AND enrollments.user_id = ?
");

$result->bind_param("ii", $enrollment_id, $user_id);
$result->execute();
$data = $result->get_result()->fetch_assoc();

if (!$data) {
    die("Payment error.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $method = "Card";
    $status = "paid";
    $amount = $data["price"];

    $stmt = $conn->prepare("
        INSERT INTO payments 
        (user_id, course_id, enrollment_id, amount, payment_date, payment_method, payment_status)
        VALUES (?, ?, ?, ?, CURDATE(), ?, ?)
    ");

    $stmt->bind_param(
        "iiidss",
        $user_id,
        $data["course_id"],
        $enrollment_id,
        $amount,
        $method,
        $status
    );

    if ($stmt->execute()) {
        header("Location: dashboard.php?payment=success");
        exit();
    } else {
        echo "Payment error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">LinguaLab</div>
</header>

<section class="page">
    <div class="form-box">
        <h1>Course Payment</h1>
        <p><?php echo $data["course_name"]; ?></p>
        <h3><?php echo $data["price"]; ?> UAH</h3>

        <form method="POST">
            <input type="text" placeholder="Card number" required>
            <input type="text" placeholder="MM/YY" required>
            <input type="text" placeholder="CVV" required>

            <button type="submit">Confirm payment</button>
        </form>
    </div>
</section>

</body>
</html>