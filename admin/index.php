<?php
require "../config/database.php";require "../includes/auth.php";require_role("admin");
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $id=(int)($_POST["donation_id"]??0);$action=$_POST["action"]??"";
 if($action==="approve"||$action==="cancel"){$status=$action==="approve"?"approved":"cancelled";$s=$pdo->prepare("UPDATE food_donations SET status=? WHERE id=? AND status='pending'");$s->execute([$status,$id]);}
 if($action==="assign"){$delivery=(int)($_POST["delivery_id"]??0);$check=$pdo->prepare("SELECT id FROM users WHERE id=? AND role='delivery'");$check->execute([$delivery]);if($check->fetch()){$s=$pdo->prepare("UPDATE food_donations SET status='assigned',delivery_id=? WHERE id=? AND status='approved'");$s->execute([$delivery,$id]);}}
 header("Location: index.php");exit;
}
$donations=$pdo->query("SELECT d.*,u.name AS donor FROM food_donations d JOIN users u ON u.id=d.user_id ORDER BY d.created_at DESC")->fetchAll();
$volunteers=$pdo->query("SELECT id,name FROM users WHERE role='delivery' ORDER BY name")->fetchAll();
$requests=$pdo->query("SELECT r.*,u.name AS requester FROM food_requests r JOIN users u ON u.id=r.user_id ORDER BY r.created_at DESC")->fetchAll();
$page_title="Admin";$base="../";require "../includes/header.php";
?>
<h1>Admin dashboard</h1><section class="card"><h2>Donations</h2><div class="table-wrap"><table><tr><th>Food / donor</th><th>Quantity</th><th>Address</th><th>Status / action</th></tr>
<?php foreach($donations as $d): ?><tr><td><?=htmlspecialchars($d["food"])?> / <?=htmlspecialchars($d["donor"])?></td><td><?=htmlspecialchars($d["quantity"])?></td><td><?=htmlspecialchars($d["address"])?></td><td><strong><?=htmlspecialchars($d["status"])?></strong>
<?php if($d["status"]==="pending"): ?><form method="post"><input type="hidden" name="donation_id" value="<?=$d["id"]?>"><button name="action" value="approve">Approve</button> <button name="action" value="cancel">Cancel</button></form><?php elseif($d["status"]==="approved"): ?>
<form method="post"><input type="hidden" name="donation_id" value="<?=$d["id"]?>"><select name="delivery_id" required><option value="">Select volunteer</option><?php foreach($volunteers as $v): ?><option value="<?=$v["id"]?>"><?=htmlspecialchars($v["name"])?></option><?php endforeach; ?></select><button name="action" value="assign">Assign</button></form><?php endif; ?></td></tr><?php endforeach; ?>
</table></div></section>
<section class="card"><h2>Food requests</h2><div class="table-wrap"><table><tr><th>Requester</th><th>Food</th><th>Quantity</th><th>Address</th><th>Status</th></tr><?php foreach($requests as $r): ?><tr><td><?=htmlspecialchars($r["requester"])?></td><td><?=htmlspecialchars($r["food"])?></td><td><?=htmlspecialchars($r["quantity"])?></td><td><?=htmlspecialchars($r["address"])?></td><td><?=htmlspecialchars($r["status"])?></td></tr><?php endforeach; ?></table></div></section>
<?php require "../includes/footer.php"; ?>
