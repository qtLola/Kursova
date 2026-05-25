<?php
session_start();
include "db.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin_login.php");
    exit();
}

$students = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()["total"];
$active = $conn->query("SELECT COUNT(*) AS total FROM enrollments WHERE status='active'")->fetch_assoc()["total"];
$completed = $conn->query("SELECT COUNT(*) AS total FROM enrollments WHERE status='completed'")->fetch_assoc()["total"];
$reviews = $conn->query("SELECT COUNT(*) AS total FROM reviews")->fetch_assoc()["total"];

$enrollments = $conn->query("
SELECT 
    enrollments.enrollment_id,
    enrollments.status,
    enrollments.lessons_completed,
    users.first_name AS student_first,
    users.last_name AS student_last,
    courses.course_name,
    teachers.first_name AS teacher_first,
    teachers.last_name AS teacher_last
FROM enrollments
JOIN users ON enrollments.user_id = users.user_id
JOIN courses ON enrollments.course_id = courses.course_id
LEFT JOIN teachers ON enrollments.teacher_id = teachers.teacher_id
ORDER BY enrollments.enrollment_id DESC
");

$teacherStats = $conn->query("
SELECT 
    teachers.first_name,
    teachers.last_name,
    teachers.language,
    COUNT(enrollments.enrollment_id) AS active_students
FROM teachers
LEFT JOIN enrollments 
    ON teachers.teacher_id = enrollments.teacher_id
    AND enrollments.status = 'active'
GROUP BY teachers.teacher_id
");

$reviewsList = $conn->query("
SELECT 
    reviews.rating,
    reviews.comment,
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
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">LinguaLab Admin</div>
    <nav>
        <a href="index.php">Site</a>
        <a href="admin_logout.php" class="btn">Logout</a>
    </nav>
</header>

<section class="page">
    <h1>Admin Dashboard</h1>
    <p>Management panel for courses, students and reviews.</p>

    <div class="cards">
        <div class="card"><h3>Total students</h3><h4><?php echo $students; ?></h4></div>
        <div class="card"><h3>Active enrollments</h3><h4><?php echo $active; ?></h4></div>
        <div class="card"><h3>Completed courses</h3><h4><?php echo $completed; ?></h4></div>
        <div class="card"><h3>Reviews</h3><h4><?php echo $reviews; ?></h4></div>
    </div>

    <h2 style="margin-top:50px;">Enrollments</h2>

    <div class="admin-table">
        <table>
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Teacher</th>
                <th>Status</th>
                <th>Lessons</th>
                <th>Action</th>
            </tr>

            <?php while($row = $enrollments->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row["student_first"] . " " . $row["student_last"]; ?></td>
                    <td><?php echo $row["course_name"]; ?></td>
                    <td><?php echo $row["teacher_first"] . " " . $row["teacher_last"]; ?></td>
                    <td><?php echo $row["status"]; ?></td>
                    <td><?php echo $row["lessons_completed"]; ?></td>
                    <td>
                        <form action="admin_update_status.php" method="POST">
                            <input type="hidden" name="enrollment_id" value="<?php echo $row['enrollment_id']; ?>">
                            <select name="status">
                                <option value="active">active</option>
                                <option value="completed">completed</option>
                                <option value="cancelled">cancelled</option>
                            </select>
                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <h2 style="margin-top:50px;">Teachers workload</h2>

    <div class="admin-table">
        <table>
            <tr>
                <th>Teacher</th>
                <th>Language</th>
                <th>Active students</th>
            </tr>

            <?php while($t = $teacherStats->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $t["first_name"] . " " . $t["last_name"]; ?></td>
                    <td><?php echo $t["language"]; ?></td>
                    <td><?php echo $t["active_students"]; ?> / 5</td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <h2 style="margin-top:50px;">Reviews</h2>

    <div class="admin-table">
        <table>
            <tr>
                <th>Student</th>
                <th>Course</th>
                <th>Rating</th>
                <th>Comment</th>
            </tr>

            <?php while($r = $reviewsList->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $r["first_name"] . " " . $r["last_name"]; ?></td>
                    <td><?php echo $r["course_name"]; ?></td>
                    <td><?php echo $r["rating"]; ?> ⭐</td>
                    <td><?php echo $r["comment"]; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</section>

</body>
</html>