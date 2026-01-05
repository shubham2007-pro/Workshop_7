<?php
session_start();
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$message = "";

if(!$isLoggedIn){
    header("Location: login.php");
    exit();
} else {
    $message = "Welcome " . $_SESSION['username'];
}

// Get theme from cookie, default to light mode
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light_mode';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <style>
        <?php if($theme === 'dark_mode'): ?>
        body {
            background-color: #1a1a1a;
            color: white;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #2d2d2d;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
        button, a {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
        button:hover, a:hover {
            background-color: #45a049;
        }
        .logout {
            background-color: #f44336;
        }
        .logout:hover {
            background-color: #da190b;
        }
        <?php else: ?>
        body {
            background-color: #f4f4f4;
            color: #333;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        button, a {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 5px;
        }
        button:hover, a:hover {
            background-color: #45a049;
        }
        .logout {
            background-color: #f44336;
        }
        .logout:hover {
            background-color: #da190b;
        }
        <?php endif; ?>
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo htmlspecialchars($message); ?></h1>
        
        <div style="margin: 20px 0;">
            <h3>Navigation</h3>
            <a href="preference.php">Change Theme Preference</a>
            <a href="grades.php" style="background-color: #2196F3;">View Grades</a>
        </div>
        
        <form method="POST" style="display: inline;">
            <button type="submit" name="logout" class="logout">Logout</button>
        </form>
    </div>

<?php
if(isset($_POST['logout'])) {
    session_destroy();
    setcookie('theme', '', time() - 3600, '/'); // Clear theme cookie
    header("Location: login.php");
    exit();
}
?>
</body>
</html>