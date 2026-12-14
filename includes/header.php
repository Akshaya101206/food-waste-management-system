<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$page_title = $page_title ?? "FoodShare";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($page_title) ?> | FoodShare</title>
<link rel="stylesheet" href="<?= $base ?? '' ?>assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= $base ?? '' ?>index.php">FoodShare</a>
  <nav>
    <a href="<?= $base ?? '' ?>index.php">Home</a>
    <a href="<?= $base ?? '' ?>available_food.php">Available food</a>
    <?php if (!empty($_SESSION["user_id"])): ?>
      <a href="<?= $base ?? '' ?>dashboard.php">Dashboard</a>
      <a href="<?= $base ?? '' ?>logout.php">Logout</a>
    <?php else: ?>
      <a href="<?= $base ?? '' ?>register.php">Register</a>
      <a href="<?= $base ?? '' ?>login.php">Login</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
