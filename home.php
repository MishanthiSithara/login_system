<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="home-container">
    <h1>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h1>
    <a href="logout.php" class="logout-btn">Logout</a>
</div>
</body>
</html>
