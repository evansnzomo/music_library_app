<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$branch = $_SESSION['branch'];

// Find choir master in the same branch
$stmt = $conn->prepare("SELECT id, first_name, last_name, phone FROM users3 WHERE branch = ? AND role = 'choirmaster' LIMIT 1");
$stmt->bind_param("s", $branch);
$stmt->execute();
$master = $stmt->get_result()->fetch_assoc();

// Fetch messages sent to this member
$msg_stmt = $conn->prepare("
    SELECT m.message, m.created_at, u.first_name, u.last_name 
    FROM messages2 m
    JOIN users3 u ON m.sender_id = u.id
    WHERE m.receiver_id = ?
    ORDER BY m.created_at DESC
");
$msg_stmt->bind_param("i", $user_id);
$msg_stmt->execute();
$messages = $msg_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Member Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f2f6fc; }
.card { border-radius: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
.section-title {
    background-color: #003366;
    color: white;
    padding: 8px;
    border-radius: 10px;
}
.message-box {
    background: #fff;
    border-left: 4px solid #003366;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 8px;
}
</style>
</head>
<body class="p-4">
<div class="container">
    <div class="text-center mb-4">
        <h3>Welcome, <?php echo htmlspecialchars($name); ?> 👋</h3>
        <p>Branch: <strong><?php echo htmlspecialchars($branch); ?></strong></p>
    </div>

    <!-- Choir Master Info -->
    <div class="card p-3 mb-4">
        <h5 class="section-title">🎤 My Choir Master</h5>
        <?php if ($master): ?>
            <p><strong><?php echo htmlspecialchars($master['first_name'] . " " . $master['last_name']); ?></strong><br>
            Phone: <?php echo htmlspecialchars($master['phone']); ?></p>
        <?php else: ?>
            <p class="text-muted">No choir master assigned yet.</p>
        <?php endif; ?>
    </div>

    <!-- Messages Section -->
    <div class="card p-3 mb-4">
        <h5 class="section-title">📩 Messages from Choir Master</h5>
        <?php if ($messages->num_rows > 0): ?>
            <?php while ($msg = $messages->fetch_assoc()): ?>
                <div class="message-box">
                    <strong><?php echo htmlspecialchars($msg['first_name'] . " " . $msg['last_name']); ?>:</strong>
                    <p class="mb-1"><?php echo htmlspecialchars($msg['message']); ?></p>
                    <small class="text-muted"><?php echo date('F j, Y, g:i a', strtotime($msg['created_at'])); ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted">No messages yet.</p>
        <?php endif; ?>
    </div>

    <!-- Quick Access Section -->
    <div class="card p-3">
        <h5 class="section-title">🎶 Quick Access</h5>
        <div class="row text-center">
            <div class="col-md-4 mb-3"><a href="lyrics.php" class="btn btn-outline-primary w-100">Lyrics</a></div>
            <div class="col-md-4 mb-3"><a href="choir-music.php" class="btn btn-outline-success w-100">Videos</a></div>
            <div class="col-md-4 mb-3"><a href="display-music.php" class="btn btn-outline-info w-100">Audios</a></div>
            <div class="col-md-4 mb-3"><a href="instrumentals.php" class="btn btn-outline-warning w-100">Instrumentals</a></div>
            <div class="col-md-4 mb-3"><a href="display-notifications.php" class="btn btn-outline-danger w-100">Notices</a></div>
            <div class="col-md-4 mb-3"><a href="logout.php" class="btn btn-dark w-100">Logout</a></div>
        </div>
    </div>
</div>
</body>
</html>
