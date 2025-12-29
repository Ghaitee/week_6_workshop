<?php
include 'db.php';
echo("searching for books with category:" . $_GET['search_term'] . "<br>");
$sql = "SELECT * FROM books WHERE category LIKE ?";
$stmt = $conn->prepare($sql);
$search_term = "%" . $_GET['search_term'] . "%";
$stmt->bind_param("s", $search_term);
$stmt->execute();
$result = $stmt->get_result(); 
if ($result -> num_rows > 0){
    while($row = $result-> fetch_assoc()){
        echo("<br>BOOK TITLE: " . $row['title']);
    }
}else{
    echo("prohlem00");
}
$stmt->close();
?>