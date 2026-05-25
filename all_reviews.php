<?php
include "db.php";

$result = $conn->query("
SELECT 
    reviews.rating,
    reviews.comment,
    reviews.review_date,
    users.first_name,
    users.last_name,
    courses.course_name
FROM reviews
JOIN users ON reviews.user_id = users.user_id
JOIN courses ON reviews.course_id = courses.course_id
ORDER BY reviews.review_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reviews</title>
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
    </nav>
</header>

<section class="page">
    <h1>Student Reviews</h1>
    <p>See what our students say about our courses.</p>

    <div class="cards">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?php echo $row["course_name"]; ?></h3>
                <h4><?php echo str_repeat("⭐", $row["rating"]); ?></h4>
                <p><?php echo $row["comment"]; ?></p>
                <p><b><?php echo $row["first_name"] . " " . $row["last_name"]; ?></b></p>
                <small><?php echo $row["review_date"]; ?></small>
            </div>
        <?php endwhile; ?>
    </div>
</section>

</body>
</html>