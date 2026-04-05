<?php
include 'init.php';

if (isset($_GET['id'])) {
    $taskId = intval($_GET['id']);

    // Mark task as completed
    $stmt = $connection->prepare("UPDATE tasks SET status='completed' WHERE id=?");
    $stmt->bind_param("i", $taskId);

    if ($stmt->execute()) {
        header("Location: index.php?msg=Task marked as completed successfully.");
    } else {
        header("Location: index.php?error=Failed to mark task as completed.");
    }

    $stmt->close();
} else {
    header("Location: index.php?error=Invalid task ID.");
}
exit;
