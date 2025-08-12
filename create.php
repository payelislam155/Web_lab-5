<?php
require 'db.php';
require 'functions.php';

$errors = [];
$name = $email = $department = '';
$age = null;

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
            $sql = "INSERT INTO students (name, email, age, department) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                $errors[] = 'Prepare failed: ' . $conn->error;
            } else {
                // types: s (name), s (email), i (age), s (department)
                $stmt->bind_param('ssis', $name, $email, $age, $department);
                if ($stmt->execute()) {
                    flash_set('Student added successfully.');
                    header('Location: index.php');
                    exit;
                } else {
                    $errors[] = 'Insert failed: ' . $stmt->error;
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
  <title>Add Student</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center p-4">

<div class="container" style="max-width: 600px;">
  <div class="card p-4">
    <h2 class="mb-4 text-center">Add Student</h2>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post">
      <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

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
      <div class="d-flex justify-content-between">
        <button class="btn btn-success px-4">Save</button>
        <a href="index.php" class="btn btn-secondary px-4">Cancel</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>

