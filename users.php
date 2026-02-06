<?php
include 'db2.php'; // 

// Function to handle user removal
function removeUser($pdo, $userId) {
    try {
        // Prepare the SQL DELETE statement
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        // Execute the statement with the provided user ID
        $stmt->execute([$userId]);
        
        // Check if any row was affected
        if ($stmt->rowCount() > 0) {
            return 'deleted';
        } else {
            return 'notfound';
        }
    } catch (PDOException $e) {
        // Log the error message for debugging
        error_log("Error deleting user: " . $e->getMessage());
        return 'error';
    }
}

// Handle user removal request
if (isset($_GET['remove'])) {
    $userId = intval($_GET['remove']);
    $message = removeUser($pdo, $userId);

    // Redirect with the appropriate message
    header("Location: admin.php?message=$message");
    exit;
}

// Retrieve users from the database
$stmt = $pdo->query("SELECT id, name, phone, role, email, choirname, password FROM users");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Choir masters List</h2>

        <?php if (isset($_GET['message'])): ?>
            <?php if ($_GET['message'] == 'deleted'): ?>
                <div class="alert alert-success" role="alert">
                    User has been deleted successfully.
                </div>
            <?php elseif ($_GET['message'] == 'error'): ?>
                <div class="alert alert-danger" role="alert">
                    There was an error deleting the user. Please try again.
                </div>
            <?php elseif ($_GET['message'] == 'notfound'): ?>
                <div class="alert alert-warning" role="alert">
                    User not found. No deletion occurred.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Choir branch</th>
                    <th>Password</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['id']); ?></td>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo htmlspecialchars($user['phone']); ?></td>
                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['choirname']); ?></td>
                    <td><?php echo htmlspecialchars($user['password']); ?></td>
                    <td>
                        <a href="users.php?remove=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this user?');">Remove</a>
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
