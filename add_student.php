<?php
require "session_guard.php";
require "db.php";

if($_SERVER['REQUEST_METHOD']==='POST') {
    $student_number = $_POST['student_number'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $department = $_POST['department'];

    $stmt = $conn->prepare("INSERT INTO students (student_number, full_name, email, department) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$student_number,$full_name,$email,$department);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<style>
body { font-family:Arial; margin:30px; background:#f5f5f5; }
h2 { color:#333; }
input { width:300px; padding:7px; margin:5px 0; }
button { padding:7px 15px; background:#28a745; color:white; border:none; border-radius:4px; cursor:pointer; }
a { text-decoration:none; color:white; background:#007BFF; padding:7px 15px; border-radius:4px; margin-left:10px; }
</style>
</head>
<body>
<h2>Add Student</h2>
<form method="POST">
<input type="text" name="student_number" placeholder="Student Number" required><br>
<input type="text" name="full_name" placeholder="Full Name" required><br>
<input type="email" name="email" placeholder="Email" required><br>
<input type="text" name="department" placeholder="Department" required><br><br>
<button type="submit">Add</button>
<a href="dashboard.php">Back</a>
</form>
</body>
</html>
