<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $stmt = $conn->prepare("SELECT user_id, first_name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password === $user["password"]) {
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["user_name"] = $user["first_name"];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Incorrect password.";
        }
    } else {
        $error = "User with this email was not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Log in</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">LinguaLab</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="courses.php">Courses</a>
        <a href="teachers.php">Teachers</a>
        <a href="schedule.php">Schedule</a>
        <a href="about.php">About Us</a>
    </nav>
</header>

<section class="page">
    <div class="form-box">
        <h1>Log in</h1>
        <p>Access your personal learning dashboard.</p>

        <?php if($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Email address" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Log in</button>
        </form>

        <p>Don't have an account? <a href="register.php">Create account</a></p>
    </div>
</section>

</body>
</html>