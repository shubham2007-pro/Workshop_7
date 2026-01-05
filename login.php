<?php
require 'db.php';
session_start(); // Move to top

$error = "";

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    try {
        $sql = "SELECT * FROM students WHERE student_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id]);
        $student = $stmt->fetch();
        
        if($student && password_verify($password, $student['password_hash'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $student['full_name'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "<h3 style='color:red;'>Invalid Student ID or Password. Please Try Again.</h3>";
        }
    } catch(PDOException $e) {
        $error = "<h3 style='color:red;'>Database Error. Please try again later.</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 400px;
            margin: 100px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #45a049;
        }
        .register-link {
            text-align: center;
            margin-top: 20px;
        }
        .register-link a {
            color: #2196F3;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <?php echo $error; ?>
        <form method="POST">
            Student ID: <input type="text" name="student_id" required>
            Password: <input type="password" name="password" required>
            <button type="submit">Login</button>
        </form>
        <div class="register-link">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</body>
</html>