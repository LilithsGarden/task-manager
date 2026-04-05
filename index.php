<?php
include 'init.php';

// Fetch active (non-archived) tasks
$result = $connection->query("SELECT * FROM tasks WHERE status != 'archived' ORDER BY due_date ASC");

// Fetch archived tasks
$archived = $connection->query("SELECT * FROM tasks WHERE status='archived'");
$archivedTasks = $archived->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-4">Task Manager</h2>

    <!-- Success / Error Messages -->
    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <!-- Task Form -->
    <form method="POST" action="save.php" class="mb-4">
        <div class="row g-2">
            <div class="col-md-3">
                <input type="text" name="title" class="form-control" placeholder="Task Title" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="category" class="form-control" placeholder="Category">
            </div>
            <div class="col-md-2">
                <select name="priority" class="form-select">
                    <option value="Low">Low</option>
                    <option value="Medium">Medium</option>
                    <option value="High">High</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="datetime-local" name="due_date" class="form-control">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-plus-circle"></i> Add Task
                </button>
                <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#archivedModal">
                    <i class="fa fa-archive"></i> Archived
                </button>
            </div>
        </div>
        <div class="mt-2">
            <textarea name="description" class="form-control" placeholder="Task Description"></textarea>
        </div>
    </form>

    <!-- Task List -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Due Date & Time</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td><?= htmlspecialchars($row['priority']) ?></td>
                <td><?= date("M d, Y h:i A", strtotime($row['due_date'])) ?></td>
                <td>
                    <?php if ($row['status'] === 'completed'): ?>
                        <span class="badge bg-success">Completed</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Pending</span>
                    <?php endif; ?>
                </td>
                <td>
                    <!-- View Task -->
                    <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#taskModal<?= $row['id'] ?>">
                        <i class="fa fa-eye"></i>
                    </button>
                    <!-- Edit Task -->
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>
                    <!-- Delete Task -->
                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['id'] ?>">Delete</button>
                    <!-- Complete Task -->
                    <a href="complete.php?id=<?= $row['id'] ?>" class="btn btn-success btn-sm">
                        <i class="fa fa-check"></i>
                    </a>
                    <!-- Archive Task -->
                    <a href="archive_task.php?id=<?= $row['id'] ?>" class="btn btn-secondary btn-sm">
                        <i class="fa fa-archive"></i>
                    </a>
                </td>
            </tr>

            <!-- View Modal -->
            <div class="modal fade" id="taskModal<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">View Task</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <h5><?= htmlspecialchars($row['title']) ?></h5>
                            <p><strong>Category:</strong> <?= htmlspecialchars($row['category']) ?></p>
                            <p><strong>Priority:</strong> <?= htmlspecialchars($row['priority']) ?></p>
                            <p><strong>Due:</strong> <?= htmlspecialchars($row['due_date']) ?></p>
                            <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Edit Task</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="update.php" method="POST">
                            <div class="modal-body">
                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($row['title']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Category</label>
                                    <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($row['category']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Priority</label>
                                    <select name="priority" class="form-select">
                                        <option <?= $row['priority']=="Low"?'selected':'' ?>>Low</option>
                                        <option <?= $row['priority']=="Medium"?'selected':'' ?>>Medium</option>
                                        <option <?= $row['priority']=="High"?'selected':'' ?>>High</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Due Date & Time</label>
                                    <input type="datetime-local" name="due_date" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($row['due_date'])) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($row['description']) ?></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary">Update Task</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Delete Confirmation Modal -->
            <div class="modal fade" id="deleteModal<?= $row['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">Confirm Delete</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            Are you sure you want to delete "<?= htmlspecialchars($row['title']) ?>"?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger">Yes, Delete</a>
                        </div>
                    </div>
                </div>
            </div>

        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<!-- Archived Tasks Modal -->
<div class="modal fade" id="archivedModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header bg-secondary text-white">
        <h5 class="modal-title">Archived Tasks</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <?php if (count($archivedTasks) > 0): ?>
          <table class="table table-striped">
            <thead>
              <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Due Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($archivedTasks as $task): ?>
                <tr>
                    <td><?= htmlspecialchars($task['title']) ?></td>
                    <td><?= htmlspecialchars($task['category']) ?></td>
                    <td><?= htmlspecialchars($task['priority']) ?></td>
                    <td><?= date("M d, Y h:i A", strtotime($task['due_date'])) ?></td>
                    <td>
                        <span class="badge bg-secondary"><?= htmlspecialchars($task['status']) ?></span>
                         <!-- Unarchive button -->
                        <a href="unarchive_task.php?id=<?= $task['id'] ?>" class="btn btn-sm btn-success">
                        <i class="fa fa-undo"></i> Unarchive
                        </a>
                        <a href="delete_archived.php?id=<?= $task['id'] ?>" 
                            class="btn btn-danger btn-sm ms-2"
                            onclick="return confirm('Are you sure you want to permanently delete this task?')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php else: ?>
          <p class="text-muted">No archived tasks yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php if (!empty($overdueTasks)): ?>
<div class="modal fade" id="reminderModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Task Reminder</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul>
          <?php foreach ($overdueTasks as $task): ?>
            <li><strong><?= htmlspecialchars($task['title']) ?></strong> (Due: <?= htmlspecialchars($task['due_date']) ?>)</li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Auto-trigger the reminder modal -->
<script>
document.addEventListener("DOMContentLoaded", function(){
  var reminderModal = new bootstrap.Modal(document.getElementById('reminderModal'));
  reminderModal.show();
});
</script>
<?php endif; ?>

</body>
</html>
