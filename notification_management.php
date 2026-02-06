<?php
// Database configuration
include 'db.php';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

// Handle delete request
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($id) {
        $sql = 'DELETE FROM notifications WHERE id = ?';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
    }
    header('Location: notification_management.php');
    exit;
}

// Handle edit request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $message = $_POST['message'];
    $from = $_POST['from'];

    $sql = 'UPDATE notifications SET message = ?, `from` = ? WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$message, $from, $id]);

    header('Location: notification_management.php');
    exit;
}

// Fetch notifications from the database
$sql = 'SELECT * FROM notifications ORDER BY timestamp DESC';
$stmt = $pdo->query($sql);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch single notification for editing if needed
$editNotification = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $sql = 'SELECT * FROM notifications WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $editNotification = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications Management</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .notification-table {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="my-4">Notifications Management</h1>

        <?php if ($editNotification): ?>
            <!-- Edit Form -->
            <h2>Edit Notification</h2>
            <form action="notification_management.php" method="post">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($editNotification['id']); ?>">
                <div class="form-group">
                    <label for="message">Message</label>
                    <input type="text" class="form-control" id="message" name="message" value="<?php echo htmlspecialchars($editNotification['message']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="from">From</label>
                    <input type="text" class="form-control" id="from" name="from" value="<?php echo htmlspecialchars($editNotification['from']); ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="notification_management.php" class="btn btn-secondary">Cancel</a>
            </form>
            <hr>
        <?php endif; ?>

        <!-- Notifications Table -->
        <h2>Notifications</h2>
        <table class="table table-bordered table-responsive notification-table">
            <thead>
                <tr>
                    <th>Message</th>
                    <th>From</th>
                    <th>Timestamp</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notifications as $notification): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($notification['message']); ?></td>
                        <td><?php echo htmlspecialchars($notification['from']); ?></td>
                        <td><?php echo htmlspecialchars($notification['timestamp']); ?></td>
                        <td>
                            <a href="notification_management.php?action=edit&id=<?php echo $notification['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="notification_management.php?action=delete&id=<?php echo $notification['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this notification?');">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
