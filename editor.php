<?php
include "config/db.php";
if(!isset($_SESSION['user'])) header("Location: login.php");
$user=$_SESSION['user'];
$docs=mysqli_query($conn,"SELECT * FROM documents WHERE user_id=".$user['id']." ORDER BY updated_at DESC");

if(isset($_POST['save'])){
    $title=$_POST['title'];
    $content=$_POST['content'];
    if($_POST['doc_id']!=""){
        $id=$_POST['doc_id'];
        mysqli_query($conn,"UPDATE documents SET title='$title', content='$content' WHERE id=$id AND user_id=".$user['id']);
    } else {
        mysqli_query($conn,"INSERT INTO documents (user_id,title,content) VALUES (".$user['id'].",'$title','$content')");
    }
    $msg="Document saved!";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>DocuFlow Editor</title>
<link rel="stylesheet" href="assets/style.css">
<script src="assets/script.js"></script>
</head>
<body>
<header><h2>Welcome, <?php echo $user['fullname']; ?></h2></header>
<div class="container">
<form method="POST">
<input type="hidden" name="doc_id" value="">
<input type="text" name="title" placeholder="Document Title" style="width:90%; padding:10px;" required><br>

<div class="toolbar">
<button type="button" onclick="format('bold')"><b>B</b></button>
<button type="button" onclick="format('italic')"><i>I</i></button>
<button type="button" onclick="format('underline')"><u>U</u></button>
<button type="button" onclick="format('strikeThrough')">S</button>
<select onchange="format('fontName',this.value)">
<option value="">Font</option>
<option value="Arial">Arial</option>
<option value="Times New Roman">Times New Roman</option>
<option value="Courier New">Courier New</option>
</select>
<select onchange="format('fontSize',this.value)">
<option value="">Size</option>
<option value="1">10px</option>
<option value="3">12px</option>
<option value="5">18px</option>
<option value="7">24px</option>
</select>
<input type="color" onchange="format('foreColor',this.value)">
<button type="button" onclick="format('justifyLeft')">Left</button>
<button type="button" onclick="format('justifyCenter')">Center</button>
<button type="button" onclick="format('justifyRight')">Right</button>
<button type="button" onclick="insertTable()">Table</button>
<button type="button" onclick="insertImage()">Image</button>
</div>

<div id="editor" contenteditable="true" style="width:100%; min-height:400px; border:1px solid #ccc; padding:10px;"></div>
<input type="hidden" name="content" id="contentField">
<br>
<button onclick="document.getElementById('contentField').value=document.getElementById('editor').innerHTML;">Save Document</button>
</form>

<h3>Your Documents</h3>
<?php while($d=mysqli_fetch_assoc($docs)){
    echo "<div style='padding:5px; margin:5px; border:1px solid #ccc;'><strong>".$d['title']."</strong> | <a href='download.php?id=".$d['id']."'>Download TXT</a></div>";
} ?>

<a href="logout.php" style="color:red;">Logout</a>
</div>
</body>
</html>