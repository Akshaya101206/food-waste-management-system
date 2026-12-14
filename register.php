<?php
require "config/database.php";
$page_title="Register"; $base="";
$error="";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
    $name=trim($_POST["name"]??""); $email=trim($_POST["email"]??"");
    $phone=trim($_POST["phone"]??""); $role=$_POST["role"]??"user";
    $password=$_POST["password"]??"";
    if ($name==="" || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8 || !in_array($role,["user","delivery"],true)) {
        $error="Enter a name, valid email, password of at least 8 characters, and a valid account type.";
    } else {
        try {
            $stmt=$pdo->prepare("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?,?)");
            $stmt->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT),$role]);
            header("Location: login.php?registered=1"); exit;
        } catch(PDOException $e) { $error="That email may already be registered."; }
    }
}
require "includes/header.php";
?>
<section class="card form-card"><h1>Create account</h1>
<?php if($error): ?><p class="message error"><?=htmlspecialchars($error)?></p><?php endif; ?>
<form method="post">
<label>Full name</label><input name="name" required>
<label>Email</label><input type="email" name="email" required>
<label>Phone number</label><input name="phone">
<label>Account type</label><select name="role"><option value="user">Donor / Food requester</option><option value="delivery">Delivery volunteer</option></select>
<label>Password (minimum 8 characters)</label><input type="password" name="password" minlength="8" required>
<p><button type="submit">Register</button></p>
</form><p>Already registered? <a href="login.php">Login</a></p></section>
<?php require "includes/footer.php"; ?>
