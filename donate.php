<?php
require "config/database.php";require "includes/auth.php";require_role("user");
$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $food=trim($_POST["food"]??"");$meal=$_POST["meal"]??"";$category=$_POST["category"]??"";
 $quantity=trim($_POST["quantity"]??"");$phone=trim($_POST["phone"]??"");$district=trim($_POST["district"]??"");$address=trim($_POST["address"]??"");
 if($food===""||$quantity===""||$address===""||!in_array($meal,["veg","non-veg"],true)||!in_array($category,["raw","cooked","packed"],true))$error="Please complete all required fields.";
 else{$s=$pdo->prepare("INSERT INTO food_donations(user_id,food,meal,category,quantity,phone,district,address,status) VALUES(?,?,?,?,?,?,?,?, 'pending')");
 $s->execute([$_SESSION["user_id"],$food,$meal,$category,$quantity,$phone,$district,$address]);$success=true;}
}
$page_title="Donate food";$base="";require "includes/header.php";
?>
<section class="card form-card"><h1>Donate surplus food</h1>
<?php if(!empty($success)): ?><p class="message">Donation submitted. It is waiting for admin approval.</p><?php endif; ?>
<?php if($error): ?><p class="message error"><?=htmlspecialchars($error)?></p><?php endif; ?>
<form method="post">
<label>Food name</label><input name="food" required>
<label>Meal type</label><select name="meal"><option value="veg">Vegetarian</option><option value="non-veg">Non-vegetarian</option></select>
<label>Food category</label><select name="category"><option value="cooked">Cooked</option><option value="raw">Raw</option><option value="packed">Packed</option></select>
<label>Quantity</label><input name="quantity" placeholder="Example: 20 meal boxes" required>
<label>Phone number</label><input name="phone">
<label>District / city</label><input name="district">
<label>Pickup address</label><textarea name="address" required></textarea>
<p><button>Submit donation</button></p></form></section>
<?php require "includes/footer.php"; ?>
