<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['student_id'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM Users WHERE StudentID='$id'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user'] = $id;
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
    } else {
        echo "Invalid login!";
    }
}
?>

<form method="POST">
  <input type="text" name="student_id" placeholder="Student ID" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Login</button>
</form>