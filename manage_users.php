<?php
session_start();
include 'db.php';

// Only allow access if the user is admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Handle user removal (ban)
if (isset($_GET['ban_id'])) {
    $ban_id = intval($_GET['ban_id']);
    $update = $conn->prepare("UPDATE users3 SET status = 'banned' WHERE id = ?");
    $update->bind_param("i", $ban_id);
    $update->execute();
    $update->close();
    header("Location: manage_users.php?msg=User+removed+successfully");
    exit();
}

// Fetch all users grouped by role
$roles = ['admin', 'choir_master', 'committee', 'choir_member'];
$users_by_role = [];

foreach ($roles as $role) {
    $query = $conn->prepare("SELECT id, first_name, last_name, phone, branch, status FROM users3 WHERE role = ?");
    $query->bind_param("s", $role);
    $query->execute();
    $result = $query->get_result();
    $users_by_role[$role] = $result->fetch_all(MYSQLI_ASSOC);
    $query->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Management | Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #f4f6f9;
}
.navbar {
    background-color: #003366;
}
.navbar a {
    color: #fff !important;
}
.card {
    border-radius: 15px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.1);
}
.section-title {
    background-color: #003366;
    color: #fff;
    padding: 8px 15px;
    border-radius: 10px;
}
.table th {
    background-color: #eaf0f8;
}
.btn-ban {
    background-color: #dc3545;
    color: white;
}
.btn-ban:hover {
    background-color: #b02a37;
}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">Admin User Management</a>
    <div>
      <a href="admin.php" class="btn btn-light btn-sm me-2">← Back</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <h3 class="text-center mb-4">User Management Dashboard</h3>
  <?php if (isset($_GET['msg'])): ?>
      <div class="alert alert-success text-center"><?php echo htmlspecialchars($_GET['msg']); ?></div>
  <?php endif; ?>

  <?php foreach ($users_by_role as $role => $users): ?>
      <div class="card p-3 mb-4">
        <h5 class="section-title text-capitalize"><?php echo ucfirst(str_replace('_', ' ', $role)); ?>s</h5>
        <?php if (count($users) > 0): ?>
            <div class="table-responsive">
              <table class="table table-bordered table-hover align-middle">
                <thead>
                  <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Branch</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                  <tr>
                    <td><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($user['phone']); ?></td>
                    <td><?php echo htmlspecialchars($user['branch']); ?></td>
                    <td>
                      <?php if ($user['status'] == 'active'): ?>
                        <span class="badge bg-success">Active</span>
                      <?php else: ?>
                        <span class="badge bg-danger">Banned</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php if ($user['status'] == 'active'): ?>
                        <a href="?ban_id=<?php echo $user['id']; ?>" class="btn btn-ban btn-sm" onclick="return confirm('Are you sure you want to remove this user?');">
                          Remove
                        </a>
                      <?php else: ?>
                        <button class="btn btn-secondary btn-sm" disabled>Removed</button>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
                </tbody>
              </table>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0">No <?php echo $role; ?>s found.</p>
        <?php endif; ?>
      </div>
  <?php endforeach; ?>
</div>
</body>
</html>
