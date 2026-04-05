<?php
include 'init.php';

if (isset($_GET['id'])) {
    $taskId = intval($_GET['id']);

    // Fetch task details
    $stmt = $connection->prepare("SELECT status, due_date FROM tasks WHERE id=?");
    $stmt->bind_param("i", $taskId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        header("Location: index.php?error=Task not found.");
        exit;
    }

    $task = $result->fetch_assoc();
    $stmt->close();

    $status = $task['status'];
    $dueDate = strtotime($task['due_date']);
    $now = time();

    // Allow archive only if completed OR due date is past
    if ($status === 'completed' || $dueDate < $now) {
        $updateStmt = $connection->prepare("UPDATE tasks SET status='archived' WHERE id=?");
        $updateStmt->bind_param("i", $taskId);
        if ($updateStmt->execute()) {
            header("Location: index.php?msg=Task archived successfully.");
        } else {
            header("Location: index.php?error=Failed to archive task.");
        }
        $updateStmt->close();
    } else {
        header("Location: index.php?error=Cannot archive a task that is not due or completed.");
    }
} else {
    header("Location: index.php?error=Invalid task ID.");
}
exit;
