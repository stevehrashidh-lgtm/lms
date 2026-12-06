<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "Please login first! <a href='login.php'>Login</a>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
<h2>Welcome, <?php echo $_SESSION['name']; ?>!</h2>
<p>Your Role: <?php echo $_SESSION['role']; ?></p>
<p>This is your Dashboard.</p>
<a href="logout.php">Logout</a>
</body>
</html>