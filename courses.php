<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "school_db";

$conn = new mysqli($servername, $username, $password, $database);
$schools_query = "SELECT * FROM school_info";
$schools_result = $conn->query($schools_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Courses Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 0;
        }
        h1 {
            background-color: #1690A7;
            color: white;
            padding: 20px;
            font-size: 2em;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .school {
            background: #fff;
            margin: 20px auto;
            padding: 20px;
            border-radius: 8px;
            width: 80%;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .school:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }
        .school h2 {
            color: #333;
        }
        .course {
            border-left: 4px solid #1690A7;
            padding: 10px 15px;
            background: #eef6ff;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .course strong {
            color: #1690A7;
        }
        .register {
            display: inline-block;
            margin-top: 5px;
            padding: 5px 10px;
            background-color: #1690A7;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .register:hover {
            background-color: #106d89;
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
    <h1>Information About Schools and Courses</h1>

    <?php
    if ($schools_result->num_rows > 0) {
        while ($school = $schools_result->fetch_assoc()) {
            echo "<div class='school'>";
            echo "<h2>" . $school['title'] . "</h2>";
            echo "<p>" . $school['content'] . "</p>";

            $school_id = $school['id'];
            $courses_query = "SELECT * FROM courses WHERE school_id = $school_id";
            $courses_result = $conn->query($courses_query);
            if ($courses_result->num_rows > 0) {
                echo "<h4>Courses:</h4>";
                while ($course = $courses_result->fetch_assoc()) {
                    echo "<div class='course'>";
                    echo "<strong>" . $course['course_name'] . "</strong><br>";
                    echo "<small>" . $course['description'] . "</small><br>";              
                    echo "<a class='register' href='register_course.php?course_id=" . $course['id'] . "'>Register</a>";
                    echo "</div>";
                }
            } else {
                echo "<p>No courses yet.</p>";
            }
            echo "</div>";
        }
    } else {
        echo "<p>No schools found.</p>";
    }

    $conn->close();
    ?>
     <div class="back-to-main">
            <a href="index.php">
                <img src="images/arrow.jpg" alt="Back to Main Page">
            </a>
        </div>

</body>
</html>
