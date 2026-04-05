<?php
include 'init.php';
$id = $_GET['id'];
$connection->query("DELETE FROM tasks WHERE id=$id");
header("Location: index.php");
exit();
?>