<?php
session_start();
include "db14.php";
if(!isset($_SESSION['username'])) header("Location: login14.php");

$result = $conn->query("SELECT * FROM events14 ORDER BY event_date ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Events 14</title>
    <style>
        body{background:#f0e6ff;font-family:Arial;padding:20px;}
        table{width:100%;border-collapse:collapse;background:white;}
        th, td{padding:10px;border:1px solid #ccc;text-align:left;}
        th{background:#ca79e0;color:white;}
        a{padding:4px 8px;text-decoration:none;border-radius:4px;color:white;}
        .edit{background:#ff7043;}
        .delete{background:#d32f2f;}
        .create{background:#8e2f9e;display:inline-block;margin-bottom:10px;padding:6px 12px;}
    </style>
</head>
<body>
<h2> All Events 14</h2>
<a href="create_event14.php" class="create"> Add New Event</a>
<table>
<tr><th>ID</th><th>Title</th><th>Description</th><th>Event Date</th><th>Actions</th></tr>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id'];?></td>
<td><?php echo htmlspecialchars($row['title']);?></td>
<td><?php echo htmlspecialchars($row['description']);?></td>
<td><?php echo $row['event_date'];?></td>
<td>
<a href="update_event14.php?id=<?php echo $row['id'];?>" class="edit">Edit</a>
<a href="delete_event14.php?id=<?php echo $row['id'];?>" class="delete" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
<a href="dashboard14.php" class="create">Back to Dashboard</a>
</body>
</html>
