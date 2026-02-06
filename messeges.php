<?php
include 'db2.php'; // Include database connection

// Handle message deletion
if (isset($_GET['delete'])) {
    $messageId = intval($_GET['delete']);
    try {
        $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
        $stmt->execute([$messageId]);
        $success = true;
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Retrieve messages
$stmt = $pdo->query("SELECT id, name, phone, message, sent_at FROM messages ORDER BY sent_at DESC");
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 20px;
        }
        .message-card {
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <!-- Main Content -->
    <div class="container">
        <h1 class="text-center mb-4">Messages</h1>

        <?php if (isset($success) && $success): ?>
            <div class="alert alert-success" role="alert">
                Message deleted successfully.
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if (empty($messages)): ?>
            <div class="alert alert-info" role="alert">
                No messages to display.
            </div>
        <?php else: ?>
            <?php foreach ($messages as $message): ?>
                <div class="card message-card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($message['name']); ?></h5>
                        <h6 class="card-subtitle mb-2 text-muted"><?php echo htmlspecialchars($message['phone']); ?></h6>
                        <p class="card-text"><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                        <p class="card-text">
                            <small class="text-muted">Sent at: <?php echo date('F j, Y, g:i a', strtotime($message['sent_at'])); ?></small>
                        </p>
                        <a href="?delete=<?php echo $message['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
