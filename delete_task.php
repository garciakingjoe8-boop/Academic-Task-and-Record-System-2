<?php
include 'auth.php';
include 'db.php';

$uid = $_SESSION['user_id'];
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { header('Location: tasks.php'); exit; }
$id = (int) $_GET['id'];

$r = mysqli_query($conn, "SELECT task_id FROM tasks WHERE task_id=$id AND user_id=$uid");
if (mysqli_num_rows($r) === 0) { header('Location: tasks.php'); exit; }

mysqli_query($conn, "DELETE FROM tasks WHERE task_id=$id AND user_id=$uid");
header('Location: tasks.php?deleted=1');
exit;
?>