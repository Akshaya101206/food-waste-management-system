<?php
require "config/database.php";require "includes/auth.php";require_role("user");
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $food=trim($_POST["food"]??"");$quantity=trim($_POST["quantity"]??"");$phone=trim($_POST["phone"]??"");$address=trim($_POST["address"]??"");
 if($food!==""&&$quantity!==""&&$address!==""){$s=$pdo->prepare("INSERT INTO food_requests(user_id,food,quantity,phone,address,status) VALUES(?,?,?,?,?,'pending')");$s->execute([$_SESSION["user_id"],$food,$quantity,$phone,$address]);$success=true;}
}
$page_title="Request food";$base="";require "includes/header.php";
?>
<section class="card form-card"><h1>Request food</h1>
<?php if(!empty($success)): ?><p class="message">Your request was submitted for review.</p><?php endif; ?>
<form method="post"><label>Food needed</label><input name="food" required><label>Quantity / number of people</label><input name="quantity" required><label>Phone</label><input name="phone"><label>Delivery address</label><textarea name="address" required></textarea><p><button>Submit request</button></p></form></section>
<?php require "includes/footer.php"; ?>
