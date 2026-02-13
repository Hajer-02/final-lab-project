<?php
require "db.php";
session_start();

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($hash);

    if ($stmt->num_rows == 1 && $stmt->fetch() && password_verify($password, $hash)) {
        $_SESSION['username'] = $username;
        $_SESSION['last_activity'] = time();
        setcookie('username', $username, time()+3600,'/');
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid login credentials";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; }
        .container { background:#fff; padding:30px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:350px; }
        h2 { text-align:center; color:#333; }
        input { width:100%; padding:10px; margin:8px 0; border-radius:4px; border:1px solid #ccc; }
        .error { color:red; text-align:center; margin-bottom:10px; }
        .buttons { display:flex; justify-content:space-between; align-items:center; margin-top:15px; }
        .login-btn { flex:1; padding:10px; background:#007BFF; color:white; border:none; border-radius:4px; cursor:pointer; margin-right:10px; }
        .signup-btn { padding:10px; background:#28a745; color:white; text-decoration:none; border-radius:4px; text-align:center; flex-shrink:0; }
        .timeout { color:#dc3545; text-align:center; margin-bottom:10px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Login</h2>

    <?php if(isset($_GET['timeout'])): ?>
        <div class="timeout">Session expired. Please log in again.</div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <div class="buttons">
            <button type="submit" class="login-btn">Login</button>
            <a href="signup.php" class="signup-btn">Sign Up</a>
        </div>
    </form>
</div>

</body>
</html>
