<?php
session_start();
include "db.php";

$user_data = null;

if (isset($_SESSION["user_id"])) {
    $user_id = $_SESSION["user_id"];

    $userQuery = $conn->query("
        SELECT first_name, last_name, phone 
        FROM users 
        WHERE user_id = $user_id
    ");

    $user_data = $userQuery->fetch_assoc();
}

$result = $conn->query("
    SELECT courses.*, teachers.first_name, teachers.last_name
    FROM courses
    LEFT JOIN teachers ON courses.teacher_id = teachers.teacher_id
");

if (!$result) {
    die("SQL error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses</title>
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
        <a href="login.php" class="btn-outline">Log in</a>
        <a href="register.php" class="btn">Register</a>
    </div>
</header>

<?php if(isset($_GET['full'])): ?>
<div class="success-popup">
    <div class="success-box">
        <h2>No available seats</h2>
        <p>Unfortunately, there are no available places in this group. Please choose another time.</p>
        <button onclick="document.querySelector('.success-popup').style.display='none'">OK</button>
    </div>
</div>
<?php endif; ?>

<?php if(isset($_GET['already'])): ?>
<div class="success-popup">
    <div class="success-box">
        <h2>You are already enrolled</h2>
        <p>You are already registered for this course. You can view it in your personal dashboard.</p>
        <button onclick="document.querySelector('.success-popup').style.display='none'">OK</button>
    </div>
</div>
<?php endif; ?>

<section class="page">
    <h1>Our Courses</h1>
    <p>Choose a course and start your journey today</p>

    <div class="cards">
        <?php while($course = $result->fetch_assoc()): ?>
            <div class="card">
                <h3><?php echo $course["course_name"]; ?></h3>
                <p><?php echo $course["language"]; ?> · <?php echo $course["level"]; ?></p>
                <p><?php echo $course["duration_weeks"]; ?> weeks · Online</p>

                <p>
                    Teacher: 
                    <?php 
                        if ($course["first_name"]) {
                            echo $course["first_name"] . " " . $course["last_name"];
                        } else {
                            echo "Assigned by group";
                        }
                    ?>
                </p>

                <h4><?php echo $course["price"]; ?> UAH</h4>

                <a href="#"
                   class="enroll-btn"
                   data-course-id="<?php echo $course['course_id']; ?>"
                   data-course-name="<?php echo $course['course_name']; ?>">
                   Enroll now
                </a>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<div id="enrollModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>

        <h2>Course application</h2>
        <p id="courseTitle"></p>

        <form action="save_application.php" method="POST">
            <input type="hidden" name="course_id" id="courseId">

            <input type="text" 
                   value="<?php echo $user_data['first_name'] ?? ''; ?>" 
                   placeholder="First name" 
                   readonly>

            <input type="text" 
                   value="<?php echo $user_data['last_name'] ?? ''; ?>" 
                   placeholder="Last name" 
                   readonly>

            <input type="text" 
                   value="<?php echo $user_data['phone'] ?? ''; ?>" 
                   placeholder="Phone number" 
                   readonly>

            <select name="schedule_id" id="scheduleSelect" required>
                <option value="">Choose group time</option>
            </select>

            <button type="submit">Confirm enrollment</button>
        </form>
    </div>
</div>

<script>
const modal = document.getElementById("enrollModal");
const closeBtn = document.querySelector(".close");
const courseIdInput = document.getElementById("courseId");
const courseTitle = document.getElementById("courseTitle");
const scheduleSelect = document.getElementById("scheduleSelect");

document.querySelectorAll(".enroll-btn").forEach(btn => {
    btn.addEventListener("click", function(e){
        e.preventDefault();

        let courseId = this.dataset.courseId;

        courseIdInput.value = courseId;
        courseTitle.innerText = this.dataset.courseName;
        modal.style.display = "flex";

        fetch("get_schedule.php?course_id=" + courseId)
            .then(response => response.text())
            .then(data => {
                scheduleSelect.innerHTML = data;
            });
    });
});

closeBtn.onclick = function(){
    modal.style.display = "none";
}

window.onclick = function(e){
    if(e.target === modal){
        modal.style.display = "none";
    }
}
</script>

</body>
</html>