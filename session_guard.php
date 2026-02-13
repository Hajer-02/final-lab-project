<?php
session_start();
$SESSION_TIMEOUT = 30; 

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $SESSION_TIMEOUT) {
    session_unset();
    session_destroy();
    setcookie('username', '', time() - 3600, '/');
    header("Location: login.php?timeout=1");
    exit;
}

$_SESSION['last_activity'] = time();
?>
