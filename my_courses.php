<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "school_db";

$conn = new mysqli($servername, $username, $password, $database);

if (!isset($_SESSION['student_id'])) {
    die("You must be logged in to view your courses.");
}

$user_id = $_SESSION['student_id'];
if (!filter_var($user_id, FILTER_VALIDATE_INT)) {
    die("Invalid user ID.");
}

$sql = "SELECT courses.course_name, school_info.title AS school_name, courses.description
        FROM registrations
        INNER JOIN courses ON registrations.course_id = courses.id
        INNER JOIN school_info ON courses.school_id = school_info.id
        WHERE registrations.student_id = ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Failed to prepare the query: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .course {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .course:last-child {
            border-bottom: none;
        }
        .course h3 {
            color: #1690A7;
            margin: 0;
        }
        .course p {
            margin: 5px 0 0;
            color: #666;
        }
        .empty {
            text-align: center;
            color: #999;
            font-size: 1.2em;
            margin-top: 30px;
        }
        .back-to-main {
            text-align: center;
            margin-top: 20px;
        }
        .back-to-main img {
            width: 50px;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        .back-to-main img:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>My Registered Courses</h1>

        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='course'>";
                echo "<h3>" . htmlspecialchars($row['course_name']) . " (" . htmlspecialchars($row['school_name']) . ")</h3>";
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p class='empty'>You have not registered for any courses yet.</p>";
        }
        ?>

    </div>
    <div class="back-to-main">
            <a href="index.php">
                <img src="images/arrow.jpg" alt="Back to Main Page">
            </a>
        </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
