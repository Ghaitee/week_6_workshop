<?php
include 'db.php';
echo("Deleting book with ID: " . $_GET['book_id'] . "<br>");
$sql = "DELETE FROM books WHERE book_id= ?";    
$stmt = $conn->prepare($sql);
$book_id = $_GET['book_id'];
$stmt->bind_param("i", $book_id);
$stmt->execute();
$stmt->close();
?>