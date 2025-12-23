<?php session_start();
if(isset($_SESSION['user'])) header("Location: editor.php"); ?>
<!DOCTYPE html>
<html>
<head>
<title>DocuFlow - Online Text Editor</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><h1>Welcome to DocuFlow</h1></header>
<div class="container" style="text-align:center;">
<p>Create, edit, and save your documents online</p>
<a href="register.php"><button>Register</button></a>
<a href="login.php"><button>Login</button></a>
</div>
</body>
</html>