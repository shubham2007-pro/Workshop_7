<?php
require 'db.php';
session_start();
$success = "";

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $password = $_POST['password'];
    
    try {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO students(student_id, full_name, password_hash) VALUES(?,?,?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$student_id, $name, $hashedPassword]);
        $success = "<h3 style='color:green;'>Student registered successfully! Redirecting to login...</h3>";
        echo "<script>setTimeout(function(){ window.location.href='login.php'; }, 2000);</script>";
    } catch(PDOException $e) {
        $error = "<h3 style='color:red;'>Error: Student ID may already exist. Please try a different ID.</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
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
            background-color: #2196F3;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #1976D2;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
        }
        .login-link a {
            color: #4CAF50;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Register</h2>
        <?php if(isset($success)) echo $success; ?>
        <?php if(isset($error)) echo $error; ?>
        <form method="POST">
            Student ID: <input type="text" name="student_id" required>
            Full Name: <input type="text" name="name" required>
            Password: <input type="password" name="password" required>
            <button type="submit">Register</button>
        </form>
        <div class="login-link">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>
</html>