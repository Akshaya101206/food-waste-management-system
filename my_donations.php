<?php
require "config/database.php";require "includes/auth.php";require_role("user");
$s=$pdo->prepare("SELECT food,quantity,status,created_at FROM food_donations WHERE user_id=? ORDER BY created_at DESC");$s->execute([$_SESSION["user_id"]]);$rows=$s->fetchAll();
$page_title="My donations";$base="";require "includes/header.php";
?>
<h1>My donations</h1><div class="card table-wrap"><table><tr><th>Food</th><th>Quantity</th><th>Status</th><th>Submitted</th></tr>
<?php foreach($rows as $r): ?><tr><td><?=htmlspecialchars($r["food"])?></td><td><?=htmlspecialchars($r["quantity"])?></td><td class="status"><?=htmlspecialchars($r["status"])?></td><td><?=htmlspecialchars($r["created_at"])?></td></tr><?php endforeach; ?>
</table><?php if(!$rows): ?><p>You have not submitted donations yet.</p><?php endif; ?></div>
<?php require "includes/footer.php"; ?>
