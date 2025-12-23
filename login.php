<?php
include "config/db.php";
if($_POST){
    $q=mysqli_query($conn,"SELECT * FROM users WHERE email='$_POST[email]'");
    $u=mysqli_fetch_assoc($q);
    if($u && password_verify($_POST['password'],$u['password'])){
        $_SESSION['user']=$u;
        header("Location: editor.php");
        exit;
    }else{
        $error="Invalid login credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login - DocuFlow</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h2>Login</h2></header>
<div class="container" style="text-align:center;">
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
<input type="email" name="email" placeholder="Email" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button>Login</button>
</form>
<p>Don't have an account? <a href="register.php">Register</a></p>
</div>
</body>
</html>