<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<aside class="sidebar">

    <nav class="nav">
        <a href="index.php" class="<?= $current=='index.php' ? 'active' : '' ?>">
            <span class="icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
            </span>
            Dashboard
        </a>
        <a href="tasks.php" class="<?= in_array($current,['tasks.php','add_task.php','edit_task.php']) ? 'active' : '' ?>">
            <span class="icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 11l3 3L22 4"/>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
            </span>
            My Tasks
        </a>
        <a href="records.php" class="<?= $current=='records.php' ? 'active' : '' ?>">
            <span class="icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <polyline points="10 9 9 9 8 9"/>
                </svg>
            </span>
            Academic Records
        </a>
    </nav>

    <div class="sidebar-bottom">
        <div style="font-size:0.75rem;color:var(--muted);padding:4px 12px 10px;display:flex;align-items:center;gap:8px">
            <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#3d6fd4,#7c5cbf);color:white;display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:700;flex-shrink:0;">
                <?= strtoupper(substr($_SESSION['username'] ?? 'U', 0, 1)) ?>
            </div>
            <div>
                <div style="font-weight:600;color:var(--text);font-size:0.8rem"><?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></div>
                <div style="font-size:0.68rem;color:var(--muted)">Student</div>
            </div>
        </div>
        <a href="logout.php">
            <span class="icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16 17 21 12 16 7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
            </span>
            Logout
        </a>
    </div>
</aside>