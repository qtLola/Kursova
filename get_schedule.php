<?php
include "db.php";

$course_id = $_GET["course_id"];

$result = $conn->query("
SELECT 
    schedule.schedule_id,
    schedule.lesson_day,
    schedule.start_time,
    schedule.end_time,
    schedule.lesson_day_2,
    schedule.start_time_2,
    schedule.end_time_2,
    schedule.format,
    teachers.first_name,
    teachers.last_name
FROM schedule
JOIN teachers ON schedule.teacher_id = teachers.teacher_id
WHERE schedule.course_id = $course_id
");

echo '<option value="">Choose group time</option>';

while($row = $result->fetch_assoc()){

    $firstLesson = $row["lesson_day"] . ' ' . substr($row["start_time"], 0, 5) . '-' . substr($row["end_time"], 0, 5);

    $secondLesson = $row["lesson_day_2"] . ' ' . substr($row["start_time_2"], 0, 5) . '-' . substr($row["end_time_2"], 0, 5);

    echo '<option value="'.$row["schedule_id"].'">';
    echo $firstLesson . ' + ' . $secondLesson;
    echo ' | ' . $row["first_name"] . ' ' . $row["last_name"];
    echo ' | ' . $row["format"];
    echo '</option>';
}
?>