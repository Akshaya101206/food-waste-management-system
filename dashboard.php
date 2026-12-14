<?php
require "config/database.php";require "includes/auth.php";require_login();
$role=$_SESSION["role"];
$page_title="Dashboard";$base="";
require "includes/header.php";
?>
<section class="card"><h1>Welcome, <?=htmlspecialchars($_SESSION["name"])?>!</h1><p>Your account type: <strong><?=htmlspecialchars($role)?></strong></p>
<?php if($role==="admin"): ?>
<a class="button" href="admin/index.php">Open admin dashboard</a>
<?php elseif($role==="delivery"): ?>
<a class="button" href="delivery/index.php">View delivery tasks</a>
<?php else: ?>
<a class="button" href="donate.php">Donate food</a>
<a class="button secondary" href="request.php">Request food</a>
<a class="button secondary" href="my_donations.php">My donations</a>
<?php endif; ?>
</section>
<?php require "includes/footer.php"; ?>
