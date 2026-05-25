<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];
$user_name = $_SESSION["user_name"] ?? "Student";

$result = $conn->query("
SELECT 
    enrollments.enrollment_id,
    enrollments.status,
    enrollments.lessons_completed,

    courses.course_id,
    courses.course_name,
    courses.language,
    courses.level,
    courses.total_lessons,

    teachers.first_name AS teacher_first_name,
    teachers.last_name AS teacher_last_name,

    payments.payment_status,

    schedule.lesson_day,
    schedule.start_time,
    schedule.end_time,
    schedule.lesson_day_2,
    schedule.start_time_2,
    schedule.end_time_2,
    schedule.format

FROM enrollments
JOIN courses ON enrollments.course_id = courses.course_id
LEFT JOIN schedule ON enrollments.schedule_id = schedule.schedule_id
LEFT JOIN teachers ON schedule.teacher_id = teachers.teacher_id
LEFT JOIN payments ON enrollments.enrollment_id = payments.enrollment_id

WHERE enrollments.user_id = $user_id
");
if (!$result) {
    die("SQL error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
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
    <div>
        <a href="logout.php" class="btn">Logout</a>
    </div>
</header>

<section class="page">
    <h1>Welcome, <?php echo $user_name; ?>!</h1>
    <p>Your personal learning dashboard</p>

    <div class="cards">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): 
                $lessons_left = $row["total_lessons"] - $row["lessons_completed"];
                $completed = ($row["status"] == "completed");
            ?>
                <div class="card">
                    <h3><?php echo $row["course_name"]; ?></h3>
                    <p><?php echo $row["language"]; ?> · <?php echo $row["level"]; ?></p>
                    <p>Teacher: <?php echo $row["teacher_first_name"] . " " . $row["teacher_last_name"]; ?></p>
                    <p> Schedule: 
<?php echo $row["lesson_day"] . " " . substr($row["start_time"], 0, 5) . " - " . substr($row["end_time"], 0, 5); ?>
<br>
<?php echo $row["lesson_day_2"] . " " . substr($row["start_time_2"], 0, 5) . " - " . substr($row["end_time_2"], 0, 5); ?>
</p>
                    <p>Status: <b><?php echo $row["status"]; ?></b></p>
                    <p>Total lessons: <?php echo $row["total_lessons"]; ?></p>
                    <p>Completed: <?php echo $row["lessons_completed"]; ?></p>
                    <h4>Lessons left: <?php echo $lessons_left; ?></h4>
                    <?php if($row["payment_status"] == "paid"): ?>
    <p class="success">Payment status: Paid</p>
<?php else: ?>
    <p>Payment status: Unpaid</p>
    <a href="payment.php?id=<?php echo $row['enrollment_id']; ?>" class="btn">
        Pay now
    </a>
<?php endif; ?>

                    <?php if($row["status"] == "active"): ?>
                        <a href="complete_lesson.php?id=<?php echo $row['enrollment_id']; ?>" class="btn-outline">
                            Mark lesson as completed
                        </a>
                    <?php else: ?>
    <p class="success">Course completed</p>
    <button class="btn" onclick="openReviewModal(<?php echo $row['course_id']; ?>)">
    Leave review
</button>


<?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="card">
                <h3>No courses yet</h3>
                <p>You have not enrolled in any courses yet.</p>
                <a href="courses.php" class="btn">Choose a course</a>
            </div>
        <?php endif; ?>
    </div>
</section>
<div id="reviewModal" class="review-modal">

    <div class="review-box">

        <span class="close-review" onclick="closeReviewModal()">&times;</span>

        <h2>Leave review</h2>

        <form action="reviews.php" method="POST">


            <input type="hidden" name="course_id" id="reviewCourseId">

            <div class="stars">

    <label>
        <input type="radio" name="rating" value="1" required>
        ⭐️ 1
    </label>

    <label>
        <input type="radio" name="rating" value="2">
        ⭐️⭐️ 2
    </label>

    <label>
        <input type="radio" name="rating" value="3">
        ⭐️⭐️⭐️ 3
    </label>

    <label>
        <input type="radio" name="rating" value="4">
        ⭐️⭐️⭐️⭐️ 4
    </label>

    <label>
        <input type="radio" name="rating" value="5">
        ⭐️⭐️⭐️⭐️⭐️ 5
    </label>

</div>
            <textarea 
                name="comment"
                placeholder="Write your review..."
                required
            ></textarea>

            <button type="submit" class="btn">
                Submit review
            </button>

        </form>

    </div>

</div>
<script>

function openReviewModal(courseId) {

    document.getElementById("reviewModal").style.display = "flex";

    document.getElementById("reviewCourseId").value = courseId;
}

function closeReviewModal() {

    document.getElementById("reviewModal").style.display = "none";
}

</script>

</body>
</html>