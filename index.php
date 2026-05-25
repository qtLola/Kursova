<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LinguaLab</title>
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
        <a href="all_reviews.php">Reviews</a>
        <a href="schedule.php">Schedule</a>
    </nav>

    <div>
        <?php if(isset($_SESSION["user_id"])): ?>
            <a href="dashboard.php" class="btn-outline">Cabinet</a>
            <a href="logout.php" class="btn">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn-outline">Log in</a>
            <a href="register.php" class="btn">Register</a>
        <?php endif; ?>
    </div>
</header>

<section class="hero">
    <div class="hero-text">
        <span class="badge">Online Language School</span>

        <h1>Master Language <br> With Expert <span>Teachers</span></h1>

        <p>Learn English, German and Polish with interactive lessons and personal approach.</p>

        <div class="search-box">
            <input type="text" placeholder="What do you want to learn?">
            <a href="courses.php">Search Course</a>
        </div>

        <div class="features">
            <div>
                <h4>Expert Teachers</h4>
                <p>Certified and experienced instructors</p>
            </div>
            <div>
                <h4>Flexible Schedule</h4>
                <p>Study at your own pace</p>
            </div>
            <div>
                <h4>Certificate</h4>
                <p>Get a certificate after completing the course</p>
            </div>
        </div>
    </div>

    <div class="hero-img">
        <img src="images/students.jpg" alt="Students">
        <div class="discount">
            ✓ 10% off your first course
            ✓ Expert teachers
        </div>
    </div>
</section>

<section class="popular">
    <h2>Popular Courses</h2>

    <div class="cards">
        <div class="card">
            <h3>English Courses</h3>
            <p>3 levels · 12+ lessons</p>
        </div>

        <div class="card">
            <h3>German Courses</h3>
            <p>3 levels · 12+ lessons</p>
        </div>

        <div class="card">
            <h3>Polish Courses</h3>
            <p>3 levels · 12+ lessons</p>
        </div>
    </div>
</section>

</body>
</html>