<?php
include 'init.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
$title = $_POST['title'];
$description = $_POST['description'];
$category = $_POST['category'];
$priority = $_POST['priority'];
$due_date = $_POST['due_date']; 
$due_date = str_replace("T", " ", $due_date);


 
$stmt = $connection->prepare("INSERT INTO tasks (title, `description`, category, priority, due_date) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $title, $description, $category, $priority, $due_date);
$stmt->execute();
}
header("Location: index.php");
exit();
?>