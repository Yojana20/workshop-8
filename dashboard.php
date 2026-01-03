<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

// Cookie for theme
$theme = $_COOKIE['theme'] ?? "light";
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    background-color: <?php echo ($theme == "dark") ? "#000" : "#fff"; ?>;
    color: <?php echo ($theme == "dark") ? "#fff" : "#000"; ?>;
}
</style>
</head>

<body>
<h2>Welcome to Student Dashboard</h2>

<a href="preference.php">Change Theme</a> |
<a href="logout.php">Logout</a>
</body>
</html>
