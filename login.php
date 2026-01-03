<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT name, password FROM students WHERE student_id = ?"
    );
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($name, $storedHash);
        $stmt->fetch();

        if (password_verify($password, $storedHash)) {
            $_SESSION['logged_in'] = true;
            $_SESSION['student_id'] = $student_id;
            $_SESSION['name'] = $name;
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Incorrect password";
        }
    } else {
        echo "Student not found";
    }
}
?>

<h2>Login</h2>

<form method="POST">
    <input type="text" name="student_id" placeholder="Student ID" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>

<p>
Don’t have an account?
<a href="register.php">Register</a>
</p>
