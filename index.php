<?php
include 'auth.php';
include 'db.php';

$today = date('Y-m-d');
$uid   = $_SESSION['user_id'];

$total     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tasks WHERE user_id=$uid"))[0] ?? 0;
$completed = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tasks WHERE user_id=$uid AND status='Completed'"))[0] ?? 0;
$pending   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tasks WHERE user_id=$uid AND status='Pending'"))[0] ?? 0;
$ongoing   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tasks WHERE user_id=$uid AND status='Ongoing'"))[0] ?? 0;
$overdue   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tasks WHERE user_id=$uid AND deadline < '$today' AND status != 'Completed'"))[0] ?? 0;

$progress = $total > 0 ? round(($completed / $total) * 100) : 0;
$recent   = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id=$uid ORDER BY deadline ASC LIMIT 5");

$activity = mysqli_query($conn, "
    SELECT 'task' AS type, task_title AS title, subject_name, created_at FROM tasks WHERE user_id=$uid
    UNION ALL
    SELECT 'grade' AS type, CONCAT('Grade: ', grade) AS title, subject_name, NOW() AS created_at FROM records WHERE user_id=$uid
    ORDER BY created_at DESC LIMIT 4
");

$grades_res  = mysqli_query($conn, "SELECT grade FROM records WHERE user_id=$uid");
$grade_count = mysqli_num_rows($grades_res);
$grade_total = 0;
while ($g = mysqli_fetch_assoc($grades_res)) $grade_total += floatval($g['grade']);
$gpa = $grade_count > 0 ? number_format($grade_total / $grade_count, 2) : '—';

$month_start = date('Y-m-01');
$month_end   = date('Y-m-t');
$deadline_res = mysqli_query($conn, "SELECT deadline FROM tasks WHERE user_id=$uid AND deadline BETWEEN '$month_start' AND '$month_end'");
$deadline_days = [];
while ($d = mysqli_fetch_assoc($deadline_res)) $deadline_days[] = (int) date('j', strtotime($d['deadline']));

$radius  = 54;
$circ    = 2 * M_PI * $radius;
$offset  = $circ - ($progress / 100) * $circ;
$offset2 = $circ - (($ongoing / max($total,1)) * 100 / 100) * $circ;

$cal_year      = (int) date('Y');
$cal_month     = (int) date('m');
$first_day     = date('w', mktime(0,0,0,$cal_month,1,$cal_year));
$days_in_month = (int) date('t', mktime(0,0,0,$cal_month,1,$cal_year));
$today_day     = (int) date('j');
$month_name    = date('F Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATRS – Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ── Top Bar ── -->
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
        <a href="tasks.php?status=Overdue" class="topbar-icon-btn" title="Overdue Tasks">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <?php if ($overdue > 0): ?>
            <span class="notif-badge"><?= $overdue ?></span>
            <?php endif; ?>
        </a>
        <a href="records.php" class="topbar-icon-btn" title="Grade Records">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            </svg>
        </a>
        <a href="logout.php" class="user-chip">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)) ?></div>
            <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
        </a>
    </div>
</header>

<div class="layout">
<?php include 'sidebar.php'; ?>

<main class="main">
    <div class="page-header">
        <h2>Dashboard Overview</h2>
        <?php if ($overdue > 0): ?>
        <div class="alert alert-error" style="margin-top:10px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            You have <strong><?= $overdue ?></strong> overdue task<?= $overdue > 1 ? 's' : '' ?>. <a href="tasks.php?status=Overdue" style="color:inherit;font-weight:700">View →</a>
        </div>
        <?php endif; ?>
    </div>

    <div class="dash-grid">

        <!-- My Tasks -->
        <div class="card dash-tasks">
            <div class="card-header">
                <h3>My Tasks</h3>
                <a href="tasks.php" class="btn btn-ghost btn-sm">View All →</a>
            </div>
            <?php if (mysqli_num_rows($recent) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Task Name</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Priority</th>
                    </tr>
                </thead>
                <tbody>
                <?php mysqli_data_seek($recent, 0); while ($row = mysqli_fetch_assoc($recent)):
                    $st = $row['status'];
                    $dl = $row['deadline'];
                    $isOverdue  = ($dl < $today && $st != 'Completed');
                    $stLabel    = $isOverdue ? 'Overdue' : $st;
                    $stClass    = $isOverdue ? 'overdue' : strtolower(str_replace(' ','',$st));
                    $dlClass    = $isOverdue ? 'deadline-overdue' : (($dl <= date('Y-m-d', strtotime('+3 days')) && $st != 'Completed') ? 'deadline-soon' : '');
                ?>
                <tr>
                    <td>
                        <div class="task-name-cell">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                            </svg>
                            <?= htmlspecialchars($row['task_title']) ?>
                        </div>
                    </td>
                    <td class="<?= $dlClass ?>"><?= date('M j', strtotime($dl)) ?><?= $isOverdue ? ' !' : '' ?></td>
                    <td><span class="badge badge-<?= $stClass ?>"><?= $stLabel ?></span></td>
                    <td><span class="badge badge-<?= strtolower($row['priority']) ?>"><?= $row['priority'] ?></span></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#c7d4f8" stroke-width="1.5" style="margin-bottom:10px"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <p>No tasks yet. <a href="add_task.php" style="color:var(--accent)">Add your first task!</a></p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Task Progress Donut -->
        <div class="card dash-progress">
            <div class="card-header"><h3>Task Progress</h3></div>
            <div class="donut-wrap">
                <div class="donut-svg-wrap">
                    <svg viewBox="0 0 140 140">
                        <circle cx="70" cy="70" r="<?= $radius ?>" fill="none" stroke="#e8eeff" stroke-width="14"/>
                        <circle cx="70" cy="70" r="<?= $radius ?>" fill="none" stroke="#a78bfa" stroke-width="14"
                                stroke-dasharray="<?= $circ ?>" stroke-dashoffset="<?= $offset2 ?>" stroke-linecap="round"/>
                        <circle cx="70" cy="70" r="<?= $radius ?>" fill="none" stroke="url(#donutGrad)" stroke-width="14"
                                stroke-dasharray="<?= $circ ?>" stroke-dashoffset="<?= $offset ?>" stroke-linecap="round"/>
                        <defs>
                            <linearGradient id="donutGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%"   stop-color="#3d6fd4"/>
                                <stop offset="100%" stop-color="#7c5cbf"/>
                            </linearGradient>
                        </defs>
                    </svg>
                    <div class="donut-label"><?= $progress ?>%</div>
                </div>
                <div class="donut-legend">
                    <div class="legend-item">
                        <div class="legend-dot" style="background:linear-gradient(135deg,#3d6fd4,#7c5cbf)"></div>
                        <span>Completed</span>
                        <strong style="margin-left:auto;color:var(--text)"><?= $progress ?>%</strong>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#a78bfa"></div>
                        <span>Ongoing</span>
                        <strong style="margin-left:auto;color:var(--text)"><?= $total > 0 ? round(($ongoing/$total)*100) : 0 ?>%</strong>
                    </div>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#fbbf24"></div>
                        <span>Pending</span>
                        <strong style="margin-left:auto;color:var(--text)"><?= $total > 0 ? round(($pending/$total)*100) : 0 ?>%</strong>
                    </div>
                    <?php if ($overdue > 0): ?>
                    <div class="legend-item">
                        <div class="legend-dot" style="background:#ef4444"></div>
                        <span>Overdue</span>
                        <strong style="margin-left:auto;color:var(--red)"><?= $overdue ?></strong>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions + Recent Activity -->
        <div class="card dash-quick">
            <div class="card-header"><h3>Quick Actions</h3></div>
            <div class="quick-actions-grid">
                <a href="add_task.php" class="quick-btn">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
                    </svg>
                    Add New Task
                </a>
                <a href="records.php" class="quick-btn" style="background:linear-gradient(135deg,#5b21b6,#7c5cbf)">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
                    </svg>
                    Grade Report
                </a>
                <a href="tasks.php" class="quick-btn" style="background:linear-gradient(135deg,#0369a1,#0ea5e9)">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/>
                        <line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>
                    </svg>
                    All Tasks
                </a>
            </div>

            <div class="card-header" style="margin-top:4px"><h3>Recent Activity</h3></div>
            <div class="activity-list">
                <?php if (mysqli_num_rows($activity) > 0):
                    mysqli_data_seek($activity, 0);
                    while ($act = mysqli_fetch_assoc($activity)):
                        $isGrade = $act['type'] === 'grade';
                ?>
                <div class="activity-item">
                    <div class="activity-icon" style="background:<?= $isGrade ? '#f0fdf4' : '#eff6ff' ?>">
                        <?php if ($isGrade): ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
                        </svg>
                        <?php else: ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3d6fd4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                        </svg>
                        <?php endif; ?>
                    </div>
                    <div class="activity-text">
                        <strong><?= htmlspecialchars($act['title']) ?></strong>
                        <span><?= htmlspecialchars($act['subject_name']) ?></span>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div style="padding:16px;color:var(--muted);font-size:0.83rem;text-align:center">No recent activity yet.</div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Calendar -->
        <div class="card dash-calendar">
            <div class="card-header">
                <h3>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                    Upcoming Due Dates
                </h3>
            </div>
            <div class="calendar-wrap">
                <div class="cal-header">
                    <h4><?= $month_name ?></h4>
                </div>
                <div class="cal-grid">
                    <?php foreach (['Su','Mo','Tu','We','Th','Fr','Sa'] as $d): ?>
                    <div class="cal-day-name"><?= $d ?></div>
                    <?php endforeach; ?>
                    <?php
                    for ($e = 0; $e < $first_day; $e++) echo '<div class="cal-day empty"></div>';
                    for ($day = 1; $day <= $days_in_month; $day++) {
                        $cls = 'cal-day';
                        if ($day === $today_day) $cls .= ' today';
                        elseif (in_array($day, $deadline_days)) $cls .= ' has-task';
                        echo "<div class=\"$cls\">$day</div>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Record Summary -->
        <div class="card dash-records">
            <div class="card-header">
                <h3>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px">
                        <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                    </svg>
                    Record Summary
                </h3>
                <a href="records.php" class="btn btn-ghost btn-sm">Manage →</a>
            </div>
            <div class="record-summary-list">
                <div class="record-row">
                    <span style="display:flex;align-items:center;gap:8px">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3d6fd4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        GPA / Avg Grade
                    </span>
                    <span class="val"><?= $gpa ?></span>
                </div>
                <div class="record-row">
                    <span style="display:flex;align-items:center;gap:8px">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3d6fd4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                        Subjects Tracked
                    </span>
                    <span class="val"><?= $grade_count ?></span>
                </div>
                <div class="record-row">
                    <span style="display:flex;align-items:center;gap:8px">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Tasks Completed
                    </span>
                    <span class="val"><?= $completed ?></span>
                </div>
                <div class="record-row">
                    <span style="display:flex;align-items:center;gap:8px">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#3d6fd4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                        Total Tasks
                    </span>
                    <span class="val"><?= $total ?></span>
                </div>
            </div>
        </div>

    </div>
</main>
</div>

</body>
</html>