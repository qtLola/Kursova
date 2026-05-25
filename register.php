<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $check = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check_result = $check->get_result();
    if (!str_ends_with($email, "@gmail.com")) {

    $error = "Only Gmail addresses are allowed.";

} else {

    // INSERT INTO users ...
}
if (!preg_match('/^(\+380\d{9}|0\d{9})$/', $phone)) {

    $error = "Invalid phone number format.";

}
    if ($check_result->num_rows > 0) {
        $error = "This email is already registered.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, phone, email, password, registration_date) VALUES (?, ?, ?, ?, ?, CURDATE())");
        $stmt->bind_param("sssss", $first_name, $last_name, $phone, $email, $password);

        if ($stmt->execute()) {
            $_SESSION["user_id"] = $stmt->insert_id;
            $_SESSION["user_name"] = $first_name;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Registration error. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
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
        <h1>Create account</h1>
        <p>Join LinguaLab and start your language journey.</p>

        <?php if($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <form method="POST">
           
            <input type="text" name="first_name" placeholder="First name" required>
            <input type="text" name="last_name" placeholder="Last name" required>
             <input 
    type="tel" 
    name="phone"
    placeholder="+380XXXXXXXXX or 096XXXXXXX"
    pattern="^(\+380\d{9}|0\d{9})$"
    title="Enter valid Ukrainian phone number"
    required
>
        
            <input type="email" name="email" placeholder="Email address" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="login.php">Log in</a></p>
    </div>
</section>

</body>
</html>