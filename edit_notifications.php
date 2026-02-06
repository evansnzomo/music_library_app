<?php
include 'db2.php'; // Database connection

// Function to handle notification removal
function removeNotification($pdo, $notificationId) {
    try {
        $stmt = $pdo->prepare("DELETE FROM notifications WHERE id = ?");
        $stmt->execute([$notificationId]);

        if ($stmt->rowCount() > 0) {
            return 'deleted';
        } else {
            return 'notfound';
        }
    } catch (PDOException $e) {
        error_log("Error deleting notification: " . $e->getMessage());
        return 'error';
    }
}

// Function to handle notification update
function updateNotification($pdo, $notificationId, $from, $message) {
    try {
        $stmt = $pdo->prepare("UPDATE notifications SET `from` = ?, message = ? WHERE id = ?");
        $stmt->execute([$from, $message, $notificationId]);

        if ($stmt->rowCount() > 0) {
            return 'updated';
        } else {
            return 'notfound';
        }
    } catch (PDOException $e) {
        error_log("Error updating notification: " . $e->getMessage());
        return 'error';
    }
}

// Handle update request
if (isset($_POST['update'])) {
    $notificationId = intval($_POST['id']);
    $from = $_POST['from'];
    $message = $_POST['message'];
    $message = updateNotification($pdo, $notificationId, $from, $message);
    header("Location: edit_notifications.php?message=$message");
    exit;
}

// Handle delete request
if (isset($_GET['remove'])) {
    $notificationId = intval($_GET['remove']);
    $message = removeNotification($pdo, $notificationId);
    header("Location: edit_notifications.php?message=$message");
    exit;
}

// Retrieve notifications from the database
$stmt = $pdo->query("SELECT id, `from`, message, timestamp FROM notifications");
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Notifications</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Notifications</h2>

        <?php if (isset($_GET['message'])): ?>
            <?php if ($_GET['message'] == 'deleted'): ?>
                <div class="alert alert-success" role="alert">
                    Notification has been deleted successfully.
                </div>
            <?php elseif ($_GET['message'] == 'error'): ?>
                <div class="alert alert-danger" role="alert">
                    There was an error processing your request. Please try again.
                </div>
            <?php elseif ($_GET['message'] == 'updated'): ?>
                <div class="alert alert-success" role="alert">
                    Notification has been updated successfully.
                </div>
            <?php elseif ($_GET['message'] == 'notfound'): ?>
                <div class="alert alert-warning" role="alert">
                    Notification not found. No action occurred.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>From</th>
                    <th>Message</th>
                    <th>Timestamp</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notifications as $notification): ?>
                <tr>
                    <td><?php echo htmlspecialchars($notification['id']); ?></td>
                    <td><?php echo htmlspecialchars($notification['from']); ?></td>
                    <td><?php echo htmlspecialchars($notification['message']); ?></td>
                    <td><?php echo htmlspecialchars($notification['timestamp']); ?></td>
                    <td>
                        <!-- Edit Button -->
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editModal<?php echo $notification['id']; ?>">
                            Edit
                        </button>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?php echo $notification['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editModalLabel">Edit Notification</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="edit_notifications.php" method="POST">
                                            <input type="hidden" name="id" value="<?php echo $notification['id']; ?>">
                                            <div class="form-group">
                                                <label for="from">From:</label>
                                                <input type="text" class="form-control" id="from" name="from" value="<?php echo htmlspecialchars($notification['from']); ?>" required>
                                            </div>
                                            <div class="form-group">
                                                <label for="message">Message:</label>
                                                <textarea class="form-control" id="message" name="message" rows="3" required><?php echo htmlspecialchars($notification['message']); ?></textarea>
                                            </div>
                                            <button type="submit" name="update" class="btn btn-primary">Update</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delete Button -->
                        <a href="edit_notifications.php?remove=<?php echo $notification['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this notification?');">
                            Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
