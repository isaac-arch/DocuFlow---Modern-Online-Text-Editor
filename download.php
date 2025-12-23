<?php
include "config/db.php";
if(!isset($_SESSION['user'])) header("Location: login.php");

$id=$_GET['id'];
$q=mysqli_query($conn,"SELECT * FROM documents WHERE id=$id AND user_id=".$_SESSION['user']['id']);
$d=mysqli_fetch_assoc($q);

if($d){
    header('Content-Type: text/plain');
    header('Content-Disposition: attachment; filename="'.$d['title'].'.txt"');
    echo $d['content'];
    exit;
}else{
    echo "Document not found or access denied.";
}
?>