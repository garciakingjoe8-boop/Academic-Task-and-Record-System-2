<?php
include 'auth.php';
include 'db.php';

$uid = $_SESSION['user_id'];
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { header('Location: tasks.php'); exit; }
$id = (int) $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM tasks WHERE task_id=$id AND user_id=$uid");
if (mysqli_num_rows($result) === 0) { header('Location: tasks.php'); exit; }
$task = mysqli_fetch_assoc($result);

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject     = mysqli_real_escape_string($conn, trim($_POST['subject_name']));
    $task_title  = mysqli_real_escape_string($conn, trim($_POST['task_title']));
    $description = mysqli_real_escape_string($conn, trim($_POST['description']));
    $deadline    = mysqli_real_escape_string($conn, $_POST['deadline']);
    $status      = mysqli_real_escape_string($conn, $_POST['status']);
    $priority    = mysqli_real_escape_string($conn, $_POST['priority']);

    if (!$subject || !$task_title || !$deadline) {
        $error = 'Subject, Task Title, and Deadline are required.';
    } else {
        $sql = "UPDATE tasks SET subject_name='$subject', task_title='$task_title',
                description='$description', deadline='$deadline',
                status='$status', priority='$priority'
                WHERE task_id=$id AND user_id=$uid";
        if (mysqli_query($conn, $sql)) {
            $success = 'Task updated successfully!';
            $task['subject_name'] = $subject; $task['task_title']  = $task_title;
            $task['description']  = $description; $task['deadline'] = $deadline;
            $task['status']       = $status; $task['priority']     = $priority;
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATRS – Edit Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
    <a href="index.php" class="topbar-logo">
        <img src="logo.png" alt="ATRS Logo" style="width:40px;height:40px;object-fit:contain;">
        <span class="topbar-logo-text">Academic Task &amp;<br>Record System</span>
    </a>
    <div class="topbar-right">
        <a href="logout.php" class="user-chip">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['username']??'U',0,1)) ?></div>
            <?= htmlspecialchars($_SESSION['username']??'User') ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </a>
    </div>
</header>

<div class="layout">
<?php include 'sidebar.php'; ?>

<main class="main">
    <div class="page-header">
        <h2>Edit Task</h2>
        <p>Update the details for this task.</p>
    </div>

    <?php if ($success): ?>
    <div class="alert alert-success">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?= htmlspecialchars($success) ?> &nbsp;<a href="tasks.php" style="color:inherit;font-weight:700">← Back to tasks</a>
    </div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert alert-error">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label for="subject_name">Subject</label>
                    <input type="text" id="subject_name" name="subject_name"
                           placeholder="e.g. Mathematics, Filipino 101..."
                           value="<?= htmlspecialchars($task['subject_name']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="task_title">Task Title</label>
                    <input type="text" id="task_title" name="task_title"
                           value="<?= htmlspecialchars($task['task_title']) ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"><?= htmlspecialchars($task['description']) ?></textarea>
            </div>

            <div class="form-row-3">
                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline"
                           value="<?= htmlspecialchars($task['deadline']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="Pending"   <?= $task['status']==='Pending'  ?'selected':'' ?>>Pending</option>
                        <option value="Ongoing"   <?= $task['status']==='Ongoing'  ?'selected':'' ?>>Ongoing</option>
                        <option value="Completed" <?= $task['status']==='Completed'?'selected':'' ?>>Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority">
                        <option value="High"   <?= $task['priority']==='High'  ?'selected':'' ?>>High</option>
                        <option value="Medium" <?= $task['priority']==='Medium'?'selected':'' ?>>Medium</option>
                        <option value="Low"    <?= $task['priority']==='Low'   ?'selected':'' ?>>Low</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Save Changes
                </button>
                <a href="tasks.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</main>
</div>

</body>
</html>