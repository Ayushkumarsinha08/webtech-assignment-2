<?php include 'config.php'; ?>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="result.php">View My Result</a><br>

<?php if ($_SESSION['role'] == 'admin'): ?>
    <a href="upload.php">Upload Result PDF</a><br>
<?php endif; ?>

<a href="class_results.php">Download Class Result</a><br>
<a href="logout.php">Logout</a>