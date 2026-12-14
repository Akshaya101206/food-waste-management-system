<?php
require "config/database.php";
$stmt=$pdo->query("SELECT d.food,d.meal,d.category,d.quantity,d.district,d.created_at,u.name AS donor FROM food_donations d JOIN users u ON u.id=d.user_id WHERE d.status IN ('approved','assigned') ORDER BY d.created_at DESC");
$items=$stmt->fetchAll();$page_title="Available food";$base="";require "includes/header.php";
?>
<h1>Available food</h1><div class="grid">
<?php foreach($items as $item): ?><section class="card"><h2><?=htmlspecialchars($item["food"])?></h2><p><?=htmlspecialchars($item["meal"])?> · <?=htmlspecialchars($item["category"])?></p><p>Quantity: <?=htmlspecialchars($item["quantity"])?></p><p>Area: <?=htmlspecialchars($item["district"]??"Not specified")?></p><p class="muted">Donor: <?=htmlspecialchars($item["donor"])?></p></section><?php endforeach; ?>
<?php if(!$items): ?><p>No approved food donations are available right now.</p><?php endif; ?>
</div><?php require "includes/footer.php"; ?>
