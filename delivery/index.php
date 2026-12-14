<?php
require "../config/database.php";require "../includes/auth.php";require_role("delivery");
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $id=(int)($_POST["id"]??0);$status=$_POST["status"]??"";
 if(in_array($status,["picked_up","delivered"],true)){$s=$pdo->prepare("UPDATE food_donations SET status=? WHERE id=? AND delivery_id=? AND status IN ('assigned','picked_up')");$s->execute([$status,$id,$_SESSION["user_id"]]);}
 header("Location: index.php");exit;
}
$s=$pdo->prepare("SELECT id,food,quantity,address,status FROM food_donations WHERE delivery_id=? ORDER BY created_at DESC");$s->execute([$_SESSION["user_id"]]);$tasks=$s->fetchAll();
$page_title="Delivery tasks";$base="../";require "../includes/header.php";
?>
<h1>My delivery tasks</h1><div class="grid">
<?php foreach($tasks as $t): ?><section class="card"><h2><?=htmlspecialchars($t["food"])?></h2><p>Quantity: <?=htmlspecialchars($t["quantity"])?></p><p>Pickup: <?=htmlspecialchars($t["address"])?></p><p>Status: <strong><?=htmlspecialchars($t["status"])?></strong></p>
<?php if($t["status"]==="assigned"): ?><form method="post"><input type="hidden" name="id" value="<?=$t["id"]?>"><input type="hidden" name="status" value="picked_up"><button>Mark picked up</button></form><?php elseif($t["status"]==="picked_up"): ?><form method="post"><input type="hidden" name="id" value="<?=$t["id"]?>"><input type="hidden" name="status" value="delivered"><button>Mark delivered</button></form><?php endif; ?></section><?php endforeach; ?>
<?php if(!$tasks): ?><p>No delivery tasks assigned yet.</p><?php endif; ?></div>
<?php require "../includes/footer.php"; ?>
