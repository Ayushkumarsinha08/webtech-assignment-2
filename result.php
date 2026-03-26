<?php
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

$id = $_SESSION['user'];

$sql = "SELECT * FROM Results WHERE StudentID='$id'";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<h3>Semester: ".$row['Semester']."</h3>";
    echo "Name: ".$row['Name']."<br>";
    echo "Subject1: ".$row['Subject1']."<br>";
    echo "Subject2: ".$row['Subject2']."<br>";
    echo "Subject3: ".$row['Subject3']."<br>";
    echo "Total: ".$row['TotalMarks']."<br>";
    echo "Percentage: ".$row['Percentage']."%<br><hr>";
}
?>
