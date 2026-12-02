<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school_db";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM students WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['student_id'] = $user['id'];
            setcookie("user_preference", "dark_mode", time() + (86400 * 30), "/");
            header("Location: index.php");
            exit();
        } else {
            echo "Password does not match.";
        }        
    } else {
        echo "No user found with this email.";
    }
    if ($user['role'] === 'admin') {
         header("Location: add_course.php");
          } else {
             header("Location: courses.php");
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            background: url('images/run.jpeg') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        * {
            font-family: sans-serif;
            box-sizing: border-box;
        }
        form {
            width: 450px;
            border: 2px solid #ccc;
            padding: 20px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 15px;
        }
        h2 {
            text-align: center;
            margin-bottom: 40px;
        }
        input {
            display: block;
            border: 2px solid #ccc;
            width: 95%;
            padding: 10px;
            margin: 10px auto;
            border-radius: 5px;
        }
        label {
            color: #000;
            font-size: 18px;
            padding: 10px;
        }
        button {
            float: right;
            background: #1690A7;
            padding: 10px 15px;
            color: #000;
            border-radius: 5px;
            margin-right: 10px;
            border: none;
        }
        button:hover {
            opacity: .7;
        }
        .error {
            background: #f2dede;
            color: #a94442;
            padding: 10px;
            width: 95%;
            border-radius: 5px;
            margin: 20px auto;
        }
    </style>
</head>
<body>
    <form action="login.php" method="post">
        <h2>Login</h2>
        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        <p>
            <label>Email</label>
            <input type="text" name="email" required>
        </p>
        <p>
            <label>Password</label>
            <input type="password" name="password" required>
        </p>
        <button type="submit">Login</button>
    </form>
</body>
</html>