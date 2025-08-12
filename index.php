<?php
require 'db.php';
require 'functions.php';

$search = '';
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

if ($search !== '') {
    $sql = "SELECT * FROM students WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $like = "%" . $search . "%";
    $stmt->bind_param('ss', $like, $like);
} else {
    $sql = "SELECT * FROM students ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$result = $stmt->get_result();
$flash = flash_get();
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student CRUD - Lab 05</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #f0f4ff, #dfe9f3);
      font-family: "Segoe UI", sans-serif;
    }
    h1 {
      color: #2c3e50;
      font-weight: bold;
    }
    .table thead {
      background-color: #0d6efd;
      color: white;
    }
    .btn-primary {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }
    .btn-primary:hover {
      background-color: #0b5ed7;
      border-color: #0a58ca;
    }
    .btn-outline-primary {
      border-color: #0d6efd;
      color: #0d6efd;
    }
    .btn-outline-primary:hover {
      background-color: #0d6efd;
      color: white;
    }
    .alert-success {
      background-color: #d1e7dd;
      color: #0f5132;
      border-color: #badbcc;
    }
    table {
      border-radius: 10px;
      overflow: hidden;
    }
    .container {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body class="p-4">
<div class="container">
  <h1 class="mb-4">Student Management</h1>

  <?php if ($flash): ?>
    <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>

  <div class="mb-3 d-flex justify-content-between">
    <form class="d-flex" method="get">
      <input class="form-control me-2" type="search" name="search" placeholder="Search by name or email" value="<?= htmlspecialchars($search) ?>">
      <button class="btn btn-outline-primary" type="submit">Search</button>
    </form>
    <a href="create.php" class="btn btn-primary">Add Student</a>
  </div>

  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Age</th>
        <th>Department</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= $row['age'] === null ? '' : (int)$row['age'] ?></td>
        <td><?= htmlspecialchars($row['department']) ?></td>
        <td>
          <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>

          <!-- Delete via POST + CSRF -->
          <form action="delete.php" method="post" class="d-inline" onsubmit="return confirm('Delete this record?');">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
