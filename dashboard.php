<?php
require "session_guard.php";
require "db.php";

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['delete_all'])) {
    $conn->query("DELETE FROM students");
    header("Location: dashboard.php");
    exit;
}

$sql = "SELECT * FROM students";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body { font-family: Arial; margin:30px; background:#f5f5f5; }
h2 { color:#333; display:inline-block; }
.top-buttons { float:right; margin-bottom:15px; }
.top-buttons a, .top-buttons button { padding:7px 15px; margin-left:5px; border-radius:4px; text-decoration:none; color:white; border:none; cursor:pointer; }
.logout-btn { background:#dc3545; }
.add-btn { background:#28a745; }
.delete-all-btn { background:#dc3545; }
table { border-collapse:collapse; width:100%; background:#fff; box-shadow:0 0 10px rgba(0,0,0,0.1); }
th, td { border:1px solid #ddd; padding:10px; text-align:center; }
th { background:#007BFF; color:white; }
a.action-btn { padding:5px 10px; border-radius:4px; color:white; text-decoration:none; }
a.edit-btn { background:#007BFF; }
a.delete-btn { background:#dc3545; }
</style>
</head>
<body>

<h2>Welcome, <?=htmlspecialchars($_SESSION['username']??$_COOKIE['username'])?></h2>

<div class="top-buttons">
<a href="logout.php" class="logout-btn">Logout</a>
<a href="add_student.php" class="add-btn">Add Student</a>
<form method="POST" style="display:inline;">
<button type="submit" name="delete_all" class="delete-all-btn" onclick="return confirm('Delete all students?')">Delete All</button>
</form>
</div>

<table>
<tr>
<th>ID</th>
<th>Student Number</th>
<th>Full Name</th>
<th>Email</th>
<th>Department</th>
<th>Action</th>
</tr>

<?php if($result->num_rows>0): ?>
<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?=$row['id']?></td>
<td><?=htmlspecialchars($row['student_number'])?></td>
<td><?=htmlspecialchars($row['full_name'])?></td>
<td><?=htmlspecialchars($row['email'])?></td>
<td><?=htmlspecialchars($row['department'])?></td>
<td>
<a href="edit_student.php?id=<?=$row['id']?>" class="action-btn edit-btn">Edit</a>
<a href="delete_student.php?id=<?=$row['id']?>" class="action-btn delete-btn" onclick="return confirm('Delete this student?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr><td colspan="6">No students found</td></tr>
<?php endif; ?>
</table>

</body>
</html>
