<?php
include 'init.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $connection->prepare("UPDATE tasks SET status='pending' WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php?msg=Task successfully unarchived!");
    } else {
        header("Location: index.php?error=Failed to unarchive task.");
    }

    $stmt->close();
}
$connection->close();
?>
