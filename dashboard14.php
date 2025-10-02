<?php
session_start();
if(!isset($_SESSION['username'])) header("Location: login14.php?msg=Please login!");
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard 14</title>
<style>
body{background:#fff0ff;font-family:Arial;text-align:center;padding:50px;}
a{display:inline-block;margin:12px;padding:12px 20px;background:#ca79e0;color:white;border-radius:8px;text-decoration:none;font-weight:bold;}
</style>
</head>
<body>
<h2>👤 Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
<a href="create_event14.php"> Add Event</a>
<a href="read_events14.php"> View Events</a>
<?php if(isset($_SESSION['role']) && $_SESSION['role']=='admin'): ?>
<a href="admin_dashboard14.php"> Admin Dashboard</a>
<?php endif; ?>
<a href="logout14.php"> Logout</a>
</body>
</html>
