<?php
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username,password) VALUES (?,?)");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $stmt->close();

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; }
        .container { background:#fff; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:350px; }
        h2 { text-align:center; color:#333; }
        input { width:100%; padding:10px; margin:8px 0; border-radius:4px; border:1px solid #ccc; }
        .buttons { display:flex; justify-content:space-between; align-items:center; margin-top:15px; }
        .signup-btn { flex:1; padding:10px; background:#28a745; color:white; border:none; border-radius:4px; cursor:pointer; margin-right:10px; }
        .login-btn { padding:10px; background:#007BFF; color:white; text-decoration:none; border-radius:4px; text-align:center; flex-shrink:0; }
    </style>
</head>
<body>

<div class="container">
    <h2>Sign Up</h2>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="buttons">
            <button type="submit" class="signup-btn">Sign Up</button>
            <a href="login.php" class="login-btn">Login</a>
        </div>
    </form>
</div>

</body>
</html>
