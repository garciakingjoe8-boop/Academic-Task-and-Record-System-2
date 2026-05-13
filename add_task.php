<?php
include 'auth.php';
include 'db.php';

$error = $success = '';
$uid   = $_SESSION['user_id'];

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
        $sql = "INSERT INTO tasks (user_id, subject_name, task_title, description, deadline, status, priority)
                VALUES ($uid,'$subject','$task_title','$description','$deadline','$status','$priority')";
        if (mysqli_query($conn, $sql)) {
            $success = 'Task added successfully!';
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
    <title>ATRS – Add Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="topbar">
    
    <a href="index.php" class="topbar-logo">
    <svg width="42" height="42" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
        <circle cx="40" cy="40" r="38" fill="white" stroke="#3d6fd4" stroke-width="2"/>
        <g transform="translate(40,40)">
            <circle r="11" fill="#3d6fd4"/>
            <circle r="6.5" fill="white"/>
            <rect x="-3" y="-17" width="6" height="7" rx="1.5" fill="#3d6fd4"/>
            <rect x="-3" y="10"  width="6" height="7" rx="1.5" fill="#3d6fd4"/>
            <rect x="10"  y="-3" width="7" height="6" rx="1.5" fill="#3d6fd4"/>
            <rect x="-17" y="-3" width="7" height="6" rx="1.5" fill="#3d6fd4"/>
            <rect x="6"  y="-15" width="6" height="7" rx="1.5" fill="#3d6fd4" transform="rotate(45)"/>
            <rect x="6"  y="8"   width="6" height="7" rx="1.5" fill="#3d6fd4" transform="rotate(45)"/>
            <rect x="-12" y="-15" width="6" height="7" rx="1.5" fill="#3d6fd4" transform="rotate(45)"/>
            <rect x="-12" y="8"   width="6" height="7" rx="1.5" fill="#3d6fd4" transform="rotate(45)"/>
            <line x1="-1" y1="-1" x2="7" y2="-9" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
        </g>
        <path d="M7 40 Q4 33 7 26 Q9 33 7 40Z" fill="#5b7cf6" opacity="0.75"/>
        <path d="M7 40 Q3 36 4 28 Q8 34 7 40Z" fill="#5b7cf6" opacity="0.5"/>
        <path d="M7 40 Q3 44 6 52 Q9 45 7 40Z" fill="#5b7cf6" opacity="0.75"/>
        <path d="M73 40 Q76 33 73 26 Q71 33 73 40Z" fill="#5b7cf6" opacity="0.75"/>
        <path d="M73 40 Q77 36 76 28 Q72 34 73 40Z" fill="#5b7cf6" opacity="0.5"/>
        <path d="M73 40 Q77 44 74 52 Q71 45 73 40Z" fill="#5b7cf6" opacity="0.75"/>
    </svg>
    <span class="topbar-logo-text">Academic Task &amp;<br>Record System</span>
</a>
    </div>
</header>

<div class="layout">
<?php include 'sidebar.php'; ?>

<main class="main">
    <div class="page-header">
        <h2>Add New Task</h2>
        <p>Fill in the task details below.</p>
    </div>

    <?php if ($success): ?>
    <div class="alert alert-success">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?= htmlspecialchars($success) ?> &nbsp;<a href="tasks.php" style="color:inherit;font-weight:700">View all tasks →</a>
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
                           value="<?= htmlspecialchars($_POST['subject_name'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="task_title">Task Title</label>
                    <input type="text" id="task_title" name="task_title"
                           placeholder="e.g. Chapter 5 Problem Set"
                           value="<?= htmlspecialchars($_POST['task_title'] ?? '') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description"
                          placeholder="Describe the task (optional)..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            </div>

            <div class="form-row-3">
                <div class="form-group">
                    <label for="deadline">Deadline</label>
                    <input type="date" id="deadline" name="deadline"
                           value="<?= htmlspecialchars($_POST['deadline'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="Pending"   <?= ($_POST['status']??'')==='Pending'  ?'selected':'' ?>>Pending</option>
                        <option value="Ongoing"   <?= ($_POST['status']??'')==='Ongoing'  ?'selected':'' ?>>Ongoing</option>
                        <option value="Completed" <?= ($_POST['status']??'')==='Completed'?'selected':'' ?>>Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="priority">Priority</label>
                    <select id="priority" name="priority">
                        <option value="High"   <?= ($_POST['priority']??'')==='High'          ?'selected':'' ?>>High</option>
                        <option value="Medium" <?= ($_POST['priority']??'Medium')==='Medium'  ?'selected':'' ?>>Medium</option>
                        <option value="Low"    <?= ($_POST['priority']??'')==='Low'           ?'selected':'' ?>>Low</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Task
                </button>
                <a href="tasks.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</main>
</div>

</body>
</html>