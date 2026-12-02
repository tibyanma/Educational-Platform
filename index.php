<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "school_db";

$conn = new mysqli($servername, $username, $password, $database);
$sql = "SELECT * FROM gallery ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ahfad University For Women</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        .menu-container {
            position: absolute;
            top: 20px;
            left: 20px;
            z-index: 999;
        }

        .menu-button {
            background: rgb(60, 140, 190);
            border: none;
            font-size: 28px;
            color: white;
            padding: 10px;
            border-radius: 4px;
            cursor: pointer;
            transition: transform 0.2s ease-in-out, color 0.3s ease-in-out;
        }

        .menu-button:hover {
            transform: rotate(90deg);
            background: #1690A7;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 50px;
            left: 0;
            background: rgb(150, 200, 230);
            padding: 10px;
            border-radius: 5px;
            width: 180px;
            box-shadow: 0px 0px 8px rgba(0, 0, 0, 0.2);
        }

        .dropdown-menu a {
            display: block;
            color: #333;
            padding: 10px;
            text-decoration: none;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
        }

        .dropdown-menu a:hover {
            background: rgb(130, 180, 210);
            color: #000;
        }

        .hero {
            position: relative;
            background: url('images/R (4).jfif') no-repeat center center/cover;
            height: 100vh;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero h1 {
            font-size: 60px;
            margin-bottom: 20px;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }

        .hero a.readmore {
            background:#1690A7;
            padding: 12px 25px;
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .hero a.readmore:hover {
            background: #1690A7;
        }

    
        .courses {
            display: flex;
            justify-content: space-around;
            padding: 40px 20px;
            background: #fff;
        }

        .course-box {
            width: 30%;
            background: #e9ecef;
            padding: 20px;
            text-align: center;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .course-box:hover {
            transform: translateY(-5px);
        }

        .course-box img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 5px;
        }

        .course-box h3 {
            margin-top: 15px;
            margin-bottom: 10px;
        }

        .course-box p {
            font-size: 14px;
            color: #555;
        }

        .course-box a {
            display: inline-block;
            margin-top: 10px;
            background: #1690A7;
            color: #fff;
            padding: 8px 15px;
            border-radius: 4px;
            text-decoration: none;
        }

        .course-box a:hover {
            background: #1690A7;
        }
    </style>
</head>
<body>

    <div class="menu-container">
        <button class="menu-button" onclick="toggleMenu()">☰</button>
        <div id="dropdown-menu" class="dropdown-menu">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="signup.php">Sign Up</a>
            <a href="courses.php">Courses</a>
            <a href="my_courses.php">My Courses</a>
            <a href="register_course.php">Register for Courses</a>
            <a href="add_course.php">Add New Course</a>
            <a href="about.php">About Us</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="hero">
        <h1>WELCOME TO AHFAD UNIVERSITY FOR WOMEN</h1>
        <a href="About.php" class="readmore">Read More</a>
    </div>

    <section class="courses">
        <div class="course-box">
            <img src="images/4321.jpeg" alt="Business Image">
            <h3>Business Administration</h3>
            <p>Learn leadership, finance, and management skills to shape future enterprises.</p>
            <a href="courses.php" class="learn-more-btn">Learn More</a>
        </div>
        <div class="course-box">
            <img src="images/mede.jpeg" alt="Medicine Image">
            <h3>Medicine</h3>
            <p>Train to become a healthcare professional with the latest medical knowledge.</p>
            <a href="courses.php" class="learn-more-btn">Learn More</a>
        </div>
        <div class="course-box">
            <img src="images/phsy.jpeg" alt="Psychology Image">
            <h3>Psychology</h3>
            <p>Explore the human mind and behavior in our advanced psychology programs.</p>
            <a href="courses.php" class="learn-more-btn">Learn More</a>
        </div>
        <div class="course-box">
            <img src="images/lang.jpeg" alt="Language Image">
            <h3>Language</h3>
            <p>Explore the human mind and behavior in our advanced psychology programs.</p>
            <a href="courses.php" class="learn-more-btn">Learn More</a>
        </div>  
    </section>

    <script>
        function toggleMenu() {
            var menu = document.getElementById("dropdown-menu");
            menu.style.display = (menu.style.display === "block") ? "none" : "block";
        }

        document.addEventListener("click", function(event) {
            var menu = document.getElementById("dropdown-menu");
            var button = document.querySelector(".menu-button");

            if (!menu.contains(event.target) && !button.contains(event.target)) {
                menu.style.display = "none";
            }
        });
    </script>

</body>
</html>