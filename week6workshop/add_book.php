<?php
include 'db.php';
echo("Adding book: " . $_POST['title'] . " by " . $_POST['author'] . "<br>");
$sql = "INSERT INTO books VALUES(NULL,'$_POST[title]','$_POST[author]','$_POST[category]','$_POST[quantity]')";
mysqli_query($conn,$sql);
?>