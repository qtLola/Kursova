<?php
$host = "192.168.109.133";
$user = "dbuser";
$password = "Dbuser123!";
$dbname = "language_courses_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>