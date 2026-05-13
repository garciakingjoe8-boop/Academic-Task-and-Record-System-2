<?php
include 'auth.php';
include 'db.php';

$error = $success = '';
$uid = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject_name']));
    $grade   = mysqli_real_escape_string($conn, trim($_POST['grade']));

    if (!$subject || !$grade) {
        $error = 'Both Subject and Grade are required.';
    } else {
        $check = mysqli_query($conn, "SELECT record_id FROM records WHERE subject_name='$subject' AND user_id=$uid");
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE records SET grade='$grade' WHERE subject_name='$subject' AND user_id=$uid");
            $success = "Grade for <strong>$subject</strong> updated!";
        } else {
            mysqli_query($conn, "INSERT INTO records (user_id, subject_name, grade) VALUES ($uid,'$subject','$grade')");
            $success = "Record for <strong>$subject</strong> added!";
        }
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM records WHERE record_id=".(int)$_GET['delete']." AND user_id=$uid");
    header('Location: records.php?deleted=1'); exit;
}

$edit_data = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $res = mysqli_query($conn, "SELECT * FROM records WHERE record_id=".(int)$_GET['edit']." AND user_id=$uid");
    if (mysqli_num_rows($res) > 0) $edit_data = mysqli_fetch_assoc($res);
}

$records = mysqli_query($conn, "SELECT * FROM records WHERE user_id=$uid ORDER BY subject_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATRS – Grade Records</title>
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
        <h2>Academic Records</h2>
        <p>Track and manage your subject grades.</p>
    </div>

    <?php if ($success): ?>
    <div class="alert alert-success">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?= $success ?>
    </div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="alert alert-error">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        Record deleted.
    </div>
    <?php endif; ?>

    <div class="form-card" style="margin-bottom:24px">
        <h3 style="font-size:1rem;font-weight:600;margin-bottom:18px;display:flex;align-items:center;gap:8px">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3d6fd4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <?php if ($edit_data): ?>
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                <?php else: ?>
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/>
                <?php endif; ?>
            </svg>
            <?= $edit_data ? 'Edit Record' : 'Add / Update Grade' ?>
        </h3>
        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label for="subject_name">Subject Name</label>
                    <input type="text" id="subject_name" name="subject_name"
                           placeholder="e.g. Mathematics, Biology..."
                           value="<?= htmlspecialchars($edit_data ? $edit_data['subject_name'] : ($_POST['subject_name'] ?? '')) ?>"
                           required>
                </div>
                <div class="form-group">
                    <label for="grade">Grade</label>
                    <input type="text" id="grade" name="grade"
                           placeholder="e.g. 1.25 or 95%"
                           value="<?= htmlspecialchars($edit_data ? $edit_data['grade'] : ($_POST['grade'] ?? '')) ?>"
                           required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?php if ($edit_data): ?>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                    Update Record
                    <?php else: ?>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Save Record
                    <?php endif; ?>
                </button>
                <?php if ($edit_data): ?>
                <a href="records.php" class="btn btn-ghost">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:6px">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                </svg>
                Grade List
            </h3>
        </div>
        <?php if (mysqli_num_rows($records) > 0): ?>
        <table>
            <thead>
                <tr><th>#</th><th>Subject</th><th>Grade</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php $i=1; while ($row = mysqli_fetch_assoc($records)): ?>
                <tr>
                    <td style="color:var(--muted)"><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                    <td>
                        <span style="font-size:1.1rem;font-weight:700;color:var(--accent)">
                            <?= htmlspecialchars($row['grade']) ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-btns">
                            <a href="records.php?edit=<?= $row['record_id'] ?>" class="btn btn-edit btn-sm">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                Edit
                            </a>
                            <a href="records.php?delete=<?= $row['record_id'] ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Delete this record?')">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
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
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#c7d4f8" stroke-width="1.5" style="margin-bottom:10px"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            <p>No grade records yet. Add one above!</p>
        </div>
        <?php endif; ?>
    </div>
</main>
</div>

</body>
</html>