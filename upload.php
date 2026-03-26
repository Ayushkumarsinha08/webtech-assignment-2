<?php
include 'config.php';

if ($_SESSION['role'] != 'admin') {
    die("Access Denied");
}

require 'vendor/autoload.php';

use Smalot\PdfParser\Parser;

if (isset($_FILES['pdf'])) {
    $file = $_FILES['pdf']['tmp_name'];

    $parser = new Parser();
    $pdf = $parser->parseFile($file);
    $text = $pdf->getText();

    // Example parsing logic (adjust according to PDF format)
    $lines = explode("\n", $text);

    foreach ($lines as $line) {
        $data = explode(" ", $line);

        if (count($data) >= 7) {
            $studentID = $data[0];
            $name = $data[1];
            $sub1 = $data[2];
            $sub2 = $data[3];
            $sub3 = $data[4];
            $total = $sub1 + $sub2 + $sub3;
            $percentage = $total / 3;

            $sql = "INSERT INTO Results 
            (StudentID, Name, Semester, Subject1, Subject2, Subject3, TotalMarks, Percentage, Class)
            VALUES ('$studentID','$name',1,'$sub1','$sub2','$sub3','$total','$percentage','6AIML')";

            $conn->query($sql);
        }
    }

    echo "PDF Uploaded & Data Stored!";
}
?>

<form method="POST" enctype="multipart/form-data">
  <input type="file" name="pdf" required>
  <button>Upload</button>
</form>
