<?php
include 'auth.php';
include 'db.php';

$error = $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['subject_name']));
    if (!$name) {
        $error = 'Subject name is required.';
    } else {
        $check = mysqli_query($conn, "SELECT subject_id FROM subjects WHERE subject_name='$name'");
        if (mysqli_num_rows($check) > 0) {
            $error = "Subject \"$name\" already exists.";
        } else {
            mysqli_query($conn, "INSERT INTO subjects (subject_name) VALUES ('$name')");
            $success = "Subject \"$name\" added!";
        }
    }
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    mysqli_query($conn, "DELETE FROM subjects WHERE subject_id=" . (int)$_GET['delete']);
    header('Location: subjects.php?deleted=1'); exit;
}

$subjects = mysqli_query($conn, "SELECT * FROM subjects ORDER BY subject_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATRS – Subjects</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<main class="main">
    <div class="page-header">
        <h2>Subject Management</h2>
        <p>Manage the list of subjects available when adding tasks.</p>
    </div>

    <?php if ($success): ?><div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div><?php endif; ?>
    <?php if ($error):   ?><div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?><div class="alert alert-success">✅ Subject removed.</div><?php endif; ?>

    <div class="form-card" style="margin-bottom:24px">
        <h3 style="font-family:var(--heading);margin-bottom:20px;font-size:1.1rem">➕ Add Subject</h3>
        <form method="POST" action="">
            <div class="form-row">
                <div class="form-group">
                    <label for="subject_name">Subject Name</label>
                    <input type="text" id="subject_name" name="subject_name"
                           placeholder="e.g. Biology, Algebra II..." required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">➕ Add Subject</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header"><h3>Subject List</h3></div>
        <?php if (mysqli_num_rows($subjects) > 0): ?>
        <table>
            <thead><tr><th>#</th><th>Subject Name</th><th>Actions</th></tr></thead>
            <tbody>
            <?php $i=1; while ($row = mysqli_fetch_assoc($subjects)): ?>
                <tr>
                    <td style="color:var(--muted)"><?= $i++ ?></td>
                    <td><?= htmlspecialchars($row['subject_name']) ?></td>
                    <td>
                        <a href="subjects.php?delete=<?= $row['subject_id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('Remove this subject?')">🗑 Remove</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty-state">
            <div class="empty-icon">📚</div>
            <p>No subjects yet. Add one above!</p>
        </div>
        <?php endif; ?>
    </div>
</main>

</body>
</html>