<?php
session_start();
include 'db.php';

// Redirect if not logged in or not a committee member
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'committee') {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'];
$branch = $_SESSION['branch'];

// Fetch all choir members in the same branch
$members_query = $conn->prepare("SELECT first_name, last_name, phone, role FROM users3 WHERE branch = ? AND role = 'choir_member'");
$members_query->bind_param("s", $branch);
$members_query->execute();
$members = $members_query->get_result();

// Fetch fellow committee members
$committee_query = $conn->prepare("SELECT first_name, last_name, phone FROM users3 WHERE branch = ? AND role = 'committee' AND id != ?");
$committee_query->bind_param("si", $branch, $_SESSION['user_id']);
$committee_query->execute();
$committee_members = $committee_query->get_result();

// Fetch tasks for committee
$tasks_query = $conn->query("SELECT title, description, created_at FROM tasks WHERE assigned_to = 'committee' ORDER BY created_at DESC");
$tasks = $tasks_query->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Committee Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #f5f7fa;
}
.navbar {
    background-color: #003366;
}
.navbar a, .navbar-brand {
    color: #fff !important;
}
.card {
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.section-title {
    background: #003366;
    color: #fff;
    padding: 10px;
    border-radius: 10px;
}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🎵 Committee Dashboard</a>
    <div>
      <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="text-center mb-4">
    <h3>Welcome, <?php echo htmlspecialchars($name); ?> 👋</h3>
    <p>Branch: <strong><?php echo htmlspecialchars($branch); ?></strong></p>
  </div>

  <!-- Tasks from Admin -->
  <div class="card p-3 mb-4">
    <h5 class="section-title">📋 Tasks from Admin</h5>
    <?php if (count($tasks) > 0): ?>
        <?php foreach ($tasks as $task): ?>
            <div class="border p-2 mb-2 rounded">
                <strong><?php echo htmlspecialchars($task['title']); ?></strong>
                <p class="mb-1"><?php echo htmlspecialchars($task['description']); ?></p>
                <small class="text-muted">Posted on: <?php echo htmlspecialchars($task['created_at']); ?></small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-muted">No tasks assigned yet.</p>
    <?php endif; ?>
  </div>

  <!-- Choir Members in Same Branch -->
  <div class="card p-3 mb-4">
    <h5 class="section-title">👥 Choir Members in <?php echo htmlspecialchars($branch); ?></h5>
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="table-primary">
          <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Role</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $members->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo ucfirst($row['role']); ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Fellow Committee Members -->
  <div class="card p-3 mb-4">
    <h5 class="section-title">🤝 Fellow Committee Members</h5>
    <?php if ($committee_members->num_rows > 0): ?>
      <ul class="list-group">
        <?php while ($com = $committee_members->fetch_assoc()): ?>
          <li class="list-group-item">
            <?php echo $com['first_name'] . " " . $com['last_name']; ?> — <small><?php echo $com['phone']; ?></small>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php else: ?>
      <p class="text-muted">You are the only committee member in this branch.</p>
    <?php endif; ?>
  </div>

  <!-- Other Choir Member Features -->
  <div class="card p-3 mb-3">
    <h5 class="section-title">🎶 Quick Access</h5>
    <div class="row text-center">
      <div class="col-md-3 mb-3"><a href="lyrics.php" class="btn btn-outline-primary w-100">Lyrics</a></div>
      <div class="col-md-3 mb-3"><a href="videos.php" class="btn btn-outline-success w-100">Videos</a></div>
      <div class="col-md-3 mb-3"><a href="audios.php" class="btn btn-outline-info w-100">Audios</a></div>
      <div class="col-md-3 mb-3"><a href="instrumentals.php" class="btn btn-outline-warning w-100">Instrumentals</a></div>
      <div class="col-md-3 mb-3"><a href="notices.php" class="btn btn-outline-danger w-100">Notices</a></div>
      <div class="col-md-3 mb-3"><a href="my_master.php" class="btn btn-outline-dark w-100">My Choir Master</a></div>
    </div>
  </div>
</div>
</body>
</html>
