<?php
require 'db.php';
require 'functions.php';

$errors = [];
// Accept id from GET for initial load; from POST for submission
$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php'); exit;
}

// Fetch existing
$stmt = $conn->prepare('SELECT * FROM students WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { header('Location: index.php'); exit; }
$student = $res->fetch_assoc();

$name = $student['name'];
$email = $student['email'];
$age = $student['age'];
$department = $student['department'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid CSRF token.';
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $age = ($_POST['age'] !== '') ? (int)$_POST['age'] : null;
        $department = trim($_POST['department'] ?? '');

        if ($name === '') $errors[] = 'Name is required.';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';

        if (empty($errors)) {
            $sql = 'UPDATE students SET name=?, email=?, age=?, department=? WHERE id=?';
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $errors[] = 'Prepare failed: ' . $conn->error;
            } else {
                // types: s (name), s (email), i (age), s (department), i (id)
                $stmt->bind_param('ssisi', $name, $email, $age, $department, $id);
                if ($stmt->execute()) {
                    flash_set('Student updated successfully.');
                    header('Location: index.php');
                    exit;
                } else {
                    $errors[] = 'Update failed: ' . $stmt->error;
                }
            }
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #e3f2fd, #bbdefb);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .container {
      background: #ffffff;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      padding: 2rem;
      max-width: 600px;
    }
    h2 {
      color: #1565c0;
      font-weight: 700;
      margin-bottom: 1.5rem;
      text-align: center;
    }
    .form-label {
      font-weight: 600;
      color: #0d47a1;
    }
    .form-control {
      border-radius: 8px;
      border: 1px solid #90caf9;
    }
    .btn-success {
      background-color: #2e7d32;
      border: none;
      border-radius: 8px;
      padding: 0.5rem 1.5rem;
      font-weight: 600;
    }
    .btn-success:hover {
      background-color: #1b5e20;
    }
    .btn-secondary {
      background-color: #546e7a;
      border: none;
      border-radius: 8px;
      padding: 0.5rem 1.5rem;
      font-weight: 600;
    }
    .alert-danger {
      border-radius: 8px;
      background-color: #ffcdd2;
      border-color: #ef9a9a;
      color: #b71c1c;
    }
  </style>
</head>
<body class="p-4">
<div class="container">
  <h2>Edit Student</h2>
  <?php if ($errors): ?>
    <div class="alert alert-danger"><ul><?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul></div>
  <?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input name="name" class="form-control" value="<?= htmlspecialchars($name) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($email) ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Age</label>
      <input name="age" type="number" class="form-control" value="<?= $age === null ? '' : (int)$age ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Department</label>
      <input name="department" class="form-control" value="<?= htmlspecialchars($department) ?>">
    </div>
    <div class="text-center">
      <button class="btn btn-success">Update</button>
      <a href="index.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
</body>
</html>

