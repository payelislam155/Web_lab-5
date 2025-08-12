<?php
require 'db.php';
require 'functions.php';

// Only allow POST deletes (safer than GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
    flash_set('Invalid CSRF token.');
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    flash_set('Invalid ID.');
    header('Location: index.php');
    exit;
}

$stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

flash_set('Student deleted.');
header('Location: index.php');
exit;
?>
