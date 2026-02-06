<?php
session_start();
include 'db.php';

// Redirect if not logged in or not a choirmaster


$name = $_SESSION['name'];
$branch = $_SESSION['branch'];
$user_id = $_SESSION['user_id'];

// Fetch choir members in the same branch
$members_query = $conn->prepare("SELECT id, first_name, last_name, phone, role FROM users3 WHERE branch = ? AND role = 'choir member'");
$members_query->bind_param("s", $branch);
$members_query->execute();
$members = $members_query->get_result();

// Fetch fellow choirmasters in the same branch
$masters_query = $conn->prepare("SELECT first_name, last_name, phone FROM users3 WHERE branch = ? AND role = 'choirmaster' AND id != ?");
$masters_query->bind_param("si", $branch, $user_id);
$masters_query->execute();
$masters = $masters_query->get_result();

// Handle sending message
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['message'], $_POST['member_id'])) {
    $message = trim($_POST['message']);
    $member_id = intval($_POST['member_id']);

    if (!empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages2 (sender_id, receiver_id, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("iis", $user_id, $member_id, $message);
        $stmt->execute();
        $success = "Message sent successfully!";
    } else {
        $error = "Message cannot be empty.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Choirmaster Dashboard</title>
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
.btn-send {
    background-color: #003366;
    color: white;
}
.btn-send:hover {
    background-color: #002244;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="#">🎵 Choirmaster Dashboard</a>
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

  <?php if (isset($success)): ?>
      <div class="alert alert-success"><?php echo $success; ?></div>
  <?php elseif (isset($error)): ?>
      <div class="alert alert-danger"><?php echo $error; ?></div>
  <?php endif; ?>

  <!-- Choir Members -->
  <div class="card p-3 mb-4">
    <h5 class="section-title">👥 Choir Members in <?php echo htmlspecialchars($branch); ?></h5>
    <div class="table-responsive">
      <table class="table table-bordered table-hover">
        <thead class="table-primary">
          <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Send Message</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $members->fetch_assoc()): ?>
          <tr>
            <td><?php echo $row['first_name'] . " " . $row['last_name']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo ucfirst($row['role']); ?></td>
            <td>
              <form method="POST" class="d-flex">
                <input type="hidden" name="member_id" value="<?php echo $row['id']; ?>">
                <input type="text" name="message" class="form-control me-2" placeholder="Type message..." required>
                <button type="submit" class="btn btn-send">Send</button>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Fellow Choirmasters -->
  <div class="card p-3 mb-4">
    <h5 class="section-title">🤝 Fellow Choir Masters</h5>
    <?php if ($masters->num_rows > 0): ?>
      <ul class="list-group">
        <?php while ($m = $masters->fetch_assoc()): ?>
          <li class="list-group-item">
            <?php echo $m['first_name'] . " " . $m['last_name']; ?> — <small><?php echo $m['phone']; ?></small>
          </li>
        <?php endwhile; ?>
      </ul>
    <?php else: ?>
      <p class="text-muted">You are the only choir master in this branch.</p>
    <?php endif; ?>
  </div>

  <!-- Quick Access -->
  <div class="card p-3 mb-3">
    <h5 class="section-title">🎶 Quick Access</h5>
    <div class="row text-center">
      <div class="col-md-2 mb-3"><a href="display-music.php" class="btn btn-outline-primary w-100">🎧 Audio</a></div>
      <div class="col-md-2 mb-3"><a href="choir-music.php" class="btn btn-outline-success w-100">🎬 Video</a></div>
      <div class="col-md-2 mb-3"><a href="display-solfa.php" class="btn btn-outline-info w-100">🎼 Solfas</a></div>
      <div class="col-md-2 mb-3"><a href="instrumentals.php" class="btn btn-outline-warning w-100">🎹 Instrumentals</a></div>
      <div class="col-md-2 mb-3"><a href="harmony.php" class="btn btn-outline-danger w-100">🎤 Harmony</a></div>
      <div class="col-md-2 mb-3"><a href="index.php" class="btn btn-outline-dark w-100">🏠 Home</a></div>
    </div>
  </div>
</div>

</body>
</html>
