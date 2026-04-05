<?php
include 'init.php';

if (isset($_GET['id'])) {
    $taskId = intval($_GET['id']);

    // Double-check that this task is archived
    $stmt = $connection->prepare("SELECT * FROM tasks WHERE id=? AND status='archived'");
    $stmt->bind_param("i", $taskId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        header("Location: index.php?error=Task not found or not archived.");
        exit;
    }
    $stmt->close();

    // Permanently delete
    $deleteStmt = $connection->prepare("DELETE FROM tasks WHERE id=?");
    $deleteStmt->bind_param("i", $taskId);

    if ($deleteStmt->execute()) {
        header("Location: index.php?msg=Archived task permanently deleted.");
    } else {
        header("Location: index.php?error=Failed to delete archived task.");
    }
    $deleteStmt->close();
} else {
    header("Location: index.php?error=Invalid task ID.");
}
exit;
