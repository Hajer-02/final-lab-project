<?php
require "session_guard.php";
require "db.php";

$id=intval($_GET['id']);
$stmt=$conn->prepare("DELETE FROM students WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->close();

header("Location: dashboard.php");
exit;
?>
