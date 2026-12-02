<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "school_db";

$conn = new mysqli($servername, $username, $password, $database);
if (!isset($_SESSION['student_id'])) {
    die("You must be logged in to register for a course.");
}

if (!isset($_GET['course_id'])) {
    header("Location: courses.php"); 
    exit();
}

$course_id = $_GET['course_id'];
$user_id = $_SESSION['student_id'];
if (!filter_var($course_id, FILTER_VALIDATE_INT)) {
    die("Invalid course ID.");
}
$check_query = "SELECT * FROM registrations WHERE student_id = ? AND course_id = ?";
$stmt = $conn->prepare($check_query);
$stmt->bind_param("ii", $user_id, $course_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    echo "You are already registered for this course.";
    exit();
}

$insert_query = "INSERT INTO registrations (student_id, course_id) VALUES (?, ?)";
$stmt = $conn->prepare($insert_query);
$stmt->bind_param("ii", $user_id, $course_id);

if ($stmt->execute()) {
    echo "Successfully registered for the course!";
} else {
    error_log("Database error: " . $conn->error);
    echo "An error occurred while registering for the course. Please try again later.";
}

$conn->close();