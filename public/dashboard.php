<?php
declare(strict_types=1);
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    header('Location: login.php', true, 302);
    exit;
}

$username = (string) $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
  <h1>Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>.</p>
  <p><a href="logout.php">Logout</a></p>
</body></html>
