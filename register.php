<?php
include "config/db.php";
if($_POST){
    $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
    mysqli_query($conn,"INSERT INTO users (fullname,email,password) VALUES ('$_POST[fullname]','$_POST[email]','$pass')");
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head><title>Register - DocuFlow</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h2>Register</h2></header>
<div class="container" style="text-align:center;">
<form method="POST">
<input type="text" name="fullname" placeholder="Full Name" required><br>
<input type="email" name="email" placeholder="Email" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<button>Register</button>
</form>
<p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>