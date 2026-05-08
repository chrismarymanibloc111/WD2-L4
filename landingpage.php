<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Landing Page</title>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>

<h3>Session Details</h3>

<p>Username: <?php echo $_SESSION['username']; ?></p>
<p>Name: <?php echo $_SESSION['name']; ?></p>

<a href="logout.php">
    <button>Logout</button>
</a>

</body>
</html>