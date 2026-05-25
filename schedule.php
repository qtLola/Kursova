<?php
include "db.php";

$result = $conn->query("
SELECT 
    schedule.*,
    courses.course_name,
    courses.language,
    courses.level
FROM schedule
JOIN courses ON schedule.course_id = courses.course_id
ORDER BY 
FIELD(lesson_day, 'Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'),
start_time
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Schedule</title>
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

<section class="schedule-page">
    <h1>Course Schedule</h1>
    <p>Two lessons per week for each course</p>

    <div class="schedule-table">
        <?php 
        $currentDay = "";
        while($row = $result->fetch_assoc()): 
        ?>
            <div class="schedule-row">
                <div class="schedule-day">
                    <?php 
                    if ($currentDay != $row['lesson_day']) {
                        echo $row['lesson_day'];
                        $currentDay = $row['lesson_day'];
                    }
                    ?>
                </div>

                <div class="schedule-time">
                    <?php echo substr($row['start_time'], 0, 5); ?> - 
                    <?php echo substr($row['end_time'], 0, 5); ?>
                </div>

                <div class="schedule-course">
                    <h3><?php echo $row['course_name']; ?></h3>
                    <p><?php echo $row['language']; ?> · <?php echo $row['level']; ?> · <?php echo $row['format']; ?></p>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

</body>
</html>