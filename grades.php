<?php
session_start();

// Check if logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$student_id = $_SESSION['student_id'] ?? 'N/A'; // We'll store student_id in session later for realism

// For demo: Sample grades data (in real app, fetch from database)
$grades = [
    ['subject' => 'Mathematics', 'grade' => 'A', 'marks' => 92],
    ['subject' => 'Physics', 'grade' => 'A-', 'marks' => 88],
    ['subject' => 'Chemistry', 'grade' => 'B+', 'marks' => 85],
    ['subject' => 'English', 'grade' => 'A', 'marks' => 90],
    ['subject' => 'Computer Science', 'grade' => 'A+', 'marks' => 95],
];

// Get theme
$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light_mode';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Grades</title>
    <style>
        <?php if($theme === 'dark_mode'): ?>
        body {
            background-color: #1a1a1a;
            color: #f0f0f0;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #2d2d2d;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.6);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #444;
        }
        th {
            background-color: #3a3a3a;
        }
        tr:hover {
            background-color: #383838;
        }
        a, button {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px 5px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-dashboard {
            background-color: #2196F3;
            color: white;
        }
        .btn-dashboard:hover {
            background-color: #1976D2;
        }
        .btn-logout {
            background-color: #f44336;
            color: white;
        }
        .btn-logout:hover {
            background-color: #d32f2f;
        }
        <?php else: ?>
        body {
            background-color: #f4f4f4;
            color: #333;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f0f0f0;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        a, button {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px 5px;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-dashboard {
            background-color: #2196F3;
            color: white;
        }
        .btn-dashboard:hover {
            background-color: #1976D2;
        }
        .btn-logout {
            background-color: #f44336;
            color: white;
        }
        .btn-logout:hover {
            background-color: #d32f2f;
        }
        <?php endif; ?>
    </style>
</head>
<body>
    <div class="container">
        <h1>My Grades</h1>
        <p><strong>Welcome back, <?php echo htmlspecialchars($username); ?>!</strong></p>
        <p>Student ID: <?php echo htmlspecialchars($student_id); ?></p>

        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Marks</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($grades as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['subject']); ?></td>
                    <td><?php echo $row['marks']; ?></td>
                    <td><strong><?php echo $row['grade']; ?></strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div>
            <a href="dashboard.php" class="btn-dashboard">← Back to Dashboard</a>
            <a href="preference.php">Theme Settings</a>
            
            <form method="POST" style="display: inline;">
                <button type="submit" name="logout" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <?php
    if (isset($_POST['logout'])) {
        session_destroy();
        setcookie('theme', '', time() - 3600, '/');
        header("Location: login.php");
        exit();
    }
    ?>
</body>
</html>