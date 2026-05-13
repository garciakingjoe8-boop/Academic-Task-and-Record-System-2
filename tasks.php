<?php
include 'auth.php';
include 'db.php';

$today = date('Y-m-d');
$uid   = $_SESSION['user_id'];

$search  = trim($_GET['search']   ?? '');
$fstatus = trim($_GET['status']   ?? '');
$fprio   = trim($_GET['priority'] ?? '');
$sort    = trim($_GET['sort']     ?? 'deadline');
$order   = in_array($sort, ['deadline','subject_name','status','priority']) ? $sort : 'deadline';

$where = ["user_id=$uid"];
if ($search)                        $where[] = "(subject_name LIKE '%" . mysqli_real_escape_string($conn,$search) . "%' OR task_title LIKE '%" . mysqli_real_escape_string($conn,$search) . "%')";
if ($fstatus && $fstatus!=='Overdue') $where[] = "status='" . mysqli_real_escape_string($conn,$fstatus) . "'";
if ($fstatus==='Overdue')           $where[] = "deadline < '$today' AND status != 'Completed'";
if ($fprio)                         $where[] = "priority='" . mysqli_real_escape_string($conn,$fprio) . "'";

$sql   = "SELECT * FROM tasks WHERE " . implode(" AND ", $where) . " ORDER BY $order ASC";
$tasks = mysqli_query($conn, $sql);
$total_found = mysqli_num_rows($tasks);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATRS – All Tasks</title>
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
        <h2>My Tasks</h2>
        <p>Search, filter, and manage all your academic tasks.</p>
    </div>

    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        Task deleted successfully.
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h3>Task List <span style="color:var(--muted);font-size:0.82rem;font-weight:400">(<?= $total_found ?> found)</span></h3>
            <a href="add_task.php" class="btn btn-primary btn-sm">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Add Task
            </a>
        </div>

        <div style="padding:14px 20px;border-bottom:1px solid var(--border)">
            <form method="GET" action="" class="filter-bar">
                <input type="text" name="search" placeholder="Search by subject or title..."
                       value="<?= htmlspecialchars($search) ?>">
                <select name="status">
                    <option value="">All Statuses</option>
                    <option value="Pending"   <?= $fstatus=='Pending'  ?'selected':'' ?>>Pending</option>
                    <option value="Ongoing"   <?= $fstatus=='Ongoing'  ?'selected':'' ?>>Ongoing</option>
                    <option value="Completed" <?= $fstatus=='Completed'?'selected':'' ?>>Completed</option>
                    <option value="Overdue"   <?= $fstatus=='Overdue'  ?'selected':'' ?>>Overdue</option>
                </select>
                <select name="priority">
                    <option value="">All Priorities</option>
                    <option value="High"   <?= $fprio=='High'  ?'selected':'' ?>>High</option>
                    <option value="Medium" <?= $fprio=='Medium'?'selected':'' ?>>Medium</option>
                    <option value="Low"    <?= $fprio=='Low'   ?'selected':'' ?>>Low</option>
                </select>
                <select name="sort">
                    <option value="deadline"     <?= $sort=='deadline'    ?'selected':'' ?>>Sort: Deadline</option>
                    <option value="subject_name" <?= $sort=='subject_name'?'selected':'' ?>>Sort: Subject</option>
                    <option value="status"       <?= $sort=='status'      ?'selected':'' ?>>Sort: Status</option>
                    <option value="priority"     <?= $sort=='priority'    ?'selected':'' ?>>Sort: Priority</option>
                </select>
                <button type="submit" class="btn btn-ghost btn-sm">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Apply
                </button>
                <a href="tasks.php" class="btn btn-ghost btn-sm">Reset</a>
            </form>
        </div>

        <?php if ($total_found > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject</th>
                    <th>Task Title</th>
                    <th>Priority</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1; while ($row = mysqli_fetch_assoc($tasks)):
                $st = $row['status']; $pr = $row['priority']; $dl = $row['deadline'];
                $isOverdue  = ($dl < $today && $st != 'Completed');
                $isSoon     = (!$isOverdue && $dl <= date('Y-m-d', strtotime('+3 days')) && $st != 'Completed');
                $stBadge    = $isOverdue ? 'overdue' : strtolower($st);
                $stLabel    = $isOverdue ? 'Overdue' : $st;
            ?>
            <tr>
                <td style="color:var(--muted)"><?= $i++ ?></td>
                <td><?= htmlspecialchars($row['subject_name']) ?></td>
                <td>
                    <div style="display:flex;align-items:center;gap:7px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <?= htmlspecialchars($row['task_title']) ?>
                    </div>
                </td>
                <td><span class="badge badge-<?= strtolower($pr) ?>"><?= $pr ?></span></td>
                <td class="<?= $isOverdue ? 'deadline-overdue' : ($isSoon ? 'deadline-soon' : '') ?>">
                    <?= htmlspecialchars($dl) ?><?= $isOverdue ? ' !' : ($isSoon ? ' !' : '') ?>
                </td>
                <td><span class="badge badge-<?= $stBadge ?>"><?= $stLabel ?></span></td>
                <td>
                    <div class="action-btns">
                        <a href="edit_task.php?id=<?= $row['task_id'] ?>" class="btn btn-edit btn-sm">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit
                        </a>
                        <a href="delete_task.php?id=<?= $row['task_id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Delete this task?')">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                            Delete
                        </a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#c7d4f8" stroke-width="1.5" style="margin-bottom:10px"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <p>No tasks match your filters. <a href="tasks.php" style="color:var(--accent)">Clear filters</a> or <a href="add_task.php" style="color:var(--accent)">add a task</a>.</p>
        </div>
        <?php endif; ?>
    </div>
</main>
</div>

</body>
</html>