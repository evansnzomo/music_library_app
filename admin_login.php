<?php
session_start();
include 'db.php';

// Initialize the login attempt counter
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
}

// Set the maximum number of allowed attempts
$maxAttempts = 8;

$errorMessage = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Check if user is blocked
    if (isset($_SESSION['blocked']) && $_SESSION['blocked'] === true) {
        $errorMessage = "You are temporarily blocked due to too many failed login attempts.";
    } else {
        // Prepare and execute SQL query
        $stmt = $conn->prepare("SELECT password FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($storedPassword);
            $stmt->fetch();

            // Verify password
            if ($password === $storedPassword) {
                $_SESSION['loggedin'] = true;
                $_SESSION['login_attempts'] = 0; // Reset attempt counter on successful login
                header("Location: admin.php"); // Redirect to your protected page
                exit();
            } else {
                $_SESSION['login_attempts']++;
                if ($_SESSION['login_attempts'] >= $maxAttempts) {
                    $_SESSION['blocked'] = true;
                    $errorMessage = "You have been blocked due to too many failed login attempts.";
                } else {
                    $errorMessage = "Invalid password. Attempt " . $_SESSION['login_attempts'] . " of " . $maxAttempts . ".";
                }
            }
        } else {
            $_SESSION['login_attempts']++;
            if ($_SESSION['login_attempts'] >= $maxAttempts) {
                $_SESSION['blocked'] = true;
                $errorMessage = "You have been blocked due to too many failed login attempts.";
            } else {
                $errorMessage = "No such user found. Attempt " . $_SESSION['login_attempts'] . " of " . $maxAttempts . ".";
            }
        }

        $stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- Bootstrap 4 CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Login</h1>

        <?php if ($errorMessage): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>

        <form action="admin_login.php" method="post">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Login</button>
        </form>
    </div>

    <!-- Bootstrap 4 JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
