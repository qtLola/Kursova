<?php
session_start();
include "db.php";
$result = $conn->query("SELECT * FROM teachers");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Teachers</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">LinguaLab</div>
    <nav>
        <a href="index.php">Home</a>
        <a href="courses.php">Courses</a>
        <a href="teachers.php">Teachers</a>
        <a href="about.php">About Us</a>
    </nav>
</header>

<section class="page">
    <h1>Our Teachers</h1>
    <p>Learn from certified professionals with years of experience.</p>

    <div class="cards">
        <?php while($teacher = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?php echo $teacher["first_name"] . " " . $teacher["last_name"]; ?></h3>
                <p><?php echo $teacher["bio"]; ?></p>
                <p><?php echo $teacher["experience_years"]; ?> years of experience</p>
                <p><?php echo $teacher["email"]; ?></p>
            </div>
        <?php endwhile; ?>
    </div>
</section>

</body>
</html>