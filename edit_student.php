<?php
require "session_guard.php";
require "db.php";

$id=intval($_GET['id']);
$stmt=$conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$result=$stmt->get_result();
$student=$result->fetch_assoc();
$stmt->close();

if($_SERVER['REQUEST_METHOD']==='POST') {
    $student_number=$_POST['student_number'];
    $full_name=$_POST['full_name'];
    $email=$_POST['email'];
    $department=$_POST['department'];

    $stmt=$conn->prepare("UPDATE students SET student_number=?, full_name=?, email=?, department=? WHERE id=?");
    $stmt->bind_param("ssssi",$student_number,$full_name,$email,$department,$id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<style>
body { font-family:Arial; margin:30px; background:#f5f5f5; }
h2 { color:#333; }
input { width:300px; padding:7px; margin:5px 0; }
button { padding:7px 15px; background:#007BFF; color:white; border:none; border-radius:4px; cursor:pointer; }
a { text-decoration:none; color:white; background:#28a745; padding:7px 15px; border-radius:4px; margin-left:10px; }
</style>
</head>
<body>
<h2>Edit Student</h2>
<form method="POST">
<input type="text" name="student_number" value="<?=htmlspecialchars($student['student_number'])?>" required><br>
<input type="text" name="full_name" value="<?=htmlspecialchars($student['full_name'])?>" required><br>
<input type="email" name="email" value="<?=htmlspecialchars($student['email'])?>" required><br>
<input type="text" name="department" value="<?=htmlspecialchars($student['department'])?>" required><br><br>
<button type="submit">Update</button>
<a href="dashboard.php">Back</a>
</form>
</body>
</html>
