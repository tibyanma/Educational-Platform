<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "school_db";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $school_id = $_POST['school_id'];
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("INSERT INTO courses (school_id, course_name, description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $school_id, $course_name, $description);

    if ($stmt->execute()) {
        echo "<p style='color: green;'>Course added successfully!</p>";
    } else {
        echo "<p style='color: red;'>Error: " . $stmt->error . "</p>";
    }
}

$schools = $conn->query("SELECT * FROM school_info");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Course</title>
    <style>
        body {
            font-family: sans-serif;
            background: url('images/lib.jpeg') no-repeat center center/cover;
            padding: 30px;
            color: #333;
        }
        form {
            background:rgba(255, 255, 255, 0.5);
            padding: 30px;
            width: 400px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(255, 255, 255, 0.5);
        }
        h2 {
            color: #1690A7;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.2);
        }
        label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }
        input, select, textarea {
            width: 100%;
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        textarea {
            resize: none;
        }
        button {
            padding: 10px 20px;
            background: #1690A7;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            transition: background 0.3s ease-in-out;
        }
        button:hover {
            background: #117890;
        }
        p {
            text-align: center;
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

    <h2 style="text-align: center;">Add New Course</h2>

    <form method="POST" action="">
        <label for="id">Select School:</label>
        <select name="id" id="id" required>
            <option value="">-- Select School --</option>
            <?php
            while ($school = $schools->fetch_assoc()) {
                echo "<option value='" . $school['id'] . "'>" . htmlspecialchars($school['title']) . "</option>";
            }
            ?>
        </select>

        <label for="course_name">Course Name:</label>
        <input type="text" name="course_name" id="course_name" placeholder="Enter course name" required>

        <label for="description">Course Description:</label>
        <textarea name="description" id="description" rows="4" placeholder="Enter course description" required></textarea>

        <button type="submit">Add Course</button>
    </form>
    <div class="back-to-main">
            <a href="index.php">
                <img src="images/arrow.jpg" alt="Back to Main Page">
            </a>
        </div>

</body>
</html>

<?php $conn->close(); ?>