<?php
session_start();
$isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

if(!$isLoggedIn){
    header("Location: login.php");
    exit();
}

// Handle theme change
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedTheme = $_POST['theme'];
    setcookie('theme', $selectedTheme, time() + (86400 * 30), "/"); // 30 days
    header("Location: preference.php"); // Refresh to apply theme immediately
    exit();
}

// Get current theme
$currentTheme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light_mode';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Theme Preference</title>
    <style>
        <?php if($currentTheme === 'dark_mode'): ?>
        body {
            background-color: #1a1a1a;
            color: white;
            font-family: Arial, sans-serif;
            padding: 40px;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            background-color: #2d2d2d;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 5px;
        }
        button:hover {
            background-color: #45a049;
        }
        .back-btn {
            background-color: #2196F3;
        }
        .back-btn:hover {
            background-color: #1976D2;
        }
        <?php else: ?>
        body {
            background-color: #f4f4f4;
            color: #333;
            font-family: Arial, sans-serif;
            padding: 40px;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 10px 5px;
        }
        button:hover {
            background-color: #45a049;
        }
        .back-btn {
            background-color: #2196F3;
        }
        .back-btn:hover {
            background-color: #1976D2;
        }
        <?php endif; ?>
    </style>
</head>
<body>
    <div class="container">
        <h2>Theme Preference</h2>
        <p>Current Theme: <strong><?php echo ucwords(str_replace('_', ' ', $currentTheme)); ?></strong></p>
        
        <form method="POST">
            <h4>Select Theme:</h4>
            <button type="submit" name="theme" value="light_mode">
                ☀️ Light Mode
            </button>
            <button type="submit" name="theme" value="dark_mode">
                🌙 Dark Mode
            </button>
        </form>
        
        <br>
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</body>
</html>