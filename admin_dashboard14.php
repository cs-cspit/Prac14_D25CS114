<?php
session_start();
include "db14.php";
if(!isset($_SESSION['username']) || $_SESSION['role']!=='admin') die("Access Denied!");

$result = $conn->query("SELECT id,username,role,created_at FROM users14 ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard 14</title>
<style>
body{background:#f0e6ff;font-family:Arial;padding:20px;}
table{width:100%;border-collapse:collapse;background:white;}
th,td{border:1px solid #ccc;padding:10px;text-align:left;}
th{background:#ca79e0;color:white;}
a{padding:4px 8px;text-decoration:none;border-radius:4px;color:white;}
.delete{background:#d32f2f;}
a.back{display:inline-block;margin-top:12px;padding:8px 12px;background:#8e2f9e;color:white;border-radius:6px;}
</style>
</head>
<body>
<h2> Admin Dashboard 14 - Users</h2>
<table>
<tr><th>ID</th><th>Username</th><th>Role</th><th>Created At</th><th>Actions</th></tr>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo htmlspecialchars($row['username']);?></td>
<td><?php echo $row['role'];?></td>
<td><?php echo $row['created_at'];?></td>
<td>
<?php if($row['username']!=='admin'): ?>
<a href="delete_user14.php?id=<?php echo $row['id'];?>" class="delete" onclick="return confirm('Delete this user?')">Delete</a>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</table>
<a href="dashboard14.php" class="back"> Back to Dashboard</a>
</body>
</html>
