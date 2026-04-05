<?php
include 'init.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
$id = $_POST['id'];
$title = $_POST['title'];
$description = $_POST['description'];
$category = $_POST['category'];
$priority = $_POST['priority'];
$due_date = $_POST['due_date']; 
$due_date = str_replace("T", " ", $due_date); 



$stmt = $connection->prepare("UPDATE tasks SET title=?, category=?, priority=?, due_date=?, `description`=? WHERE id=?");
$stmt->bind_param("sssssi", $title, $category, $priority, $due_date, $description, $id);
$stmt->execute();
}
header("Location: index.php");
exit();
?>