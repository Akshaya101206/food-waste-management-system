<?php
require "config/database.php";
if(session_status()===PHP_SESSION_NONE)session_start();
$page_title="Login";$base="";$error="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $email=trim($_POST["email"]??"");$password=$_POST["password"]??"";
 $stmt=$pdo->prepare("SELECT id,name,email,password,role FROM users WHERE email=?");$stmt->execute([$email]);$user=$stmt->fetch();
 if($user && password_verify($password,$user["password"])){
  session_regenerate_id(true);$_SESSION["user_id"]=$user["id"];$_SESSION["name"]=$user["name"];$_SESSION["role"]=$user["role"];
  header("Location: dashboard.php");exit;
 }else{$error="Incorrect email or password.";}
}
require "includes/header.php";
?>
<section class="card form-card"><h1>Login</h1>
<?php if(isset($_GET["registered"])): ?><p class="message">Registration successful. Please log in.</p><?php endif; ?>
<?php if($error): ?><p class="message error"><?=htmlspecialchars($error)?></p><?php endif; ?>
<form method="post"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" required><p><button>Login</button></p></form>
</section>
<?php require "includes/footer.php"; ?>
