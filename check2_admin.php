<?php
session_start();

// Hardcoded password (hash for better security in practice)
define('ADMIN_PASSWORD', '@mrfpcc.admin');

// Initialize variables
$error = '';
$attempts_limit = 5; // Maximum number of login attempts
$lockout_time = 15 * 60; // Lockout time in seconds (15 minutes)

// Check if the user has exceeded the maximum number of login attempts
if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= $attempts_limit) {
    $lockout_end = $_SESSION['lockout_time'] + $lockout_time;
    if (time() < $lockout_end) {
        $remaining_time = $lockout_end - time();
        $error = "Too many failed login attempts. Please try again after " . gmdate("i:s", $remaining_time);
    } else {
        // Reset the attempts and lockout time after the lockout period
        unset($_SESSION['login_attempts']);
        unset($_SESSION['lockout_time']);
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'];

    if (empty($error)) {
        // Check credentials
        if ($password === ADMIN_PASSWORD) {
            // Start the session
            $_SESSION['loggedin'] = true;

            // Reset attempts on successful login
            $_SESSION['login_attempts'] = 0;

            // Redirect to the admin page
            header('Location: admin.php');
            exit();
        } else {
            // Increment login attempts
            if (!isset($_SESSION['login_attempts'])) {
                $_SESSION['login_attempts'] = 1;
            } else {
                $_SESSION['login_attempts']++;
            }

            // Set lockout time if attempts exceed limit
            if ($_SESSION['login_attempts'] >= $attempts_limit) {
                $_SESSION['lockout_time'] = time();
                $error = "Too many failed login attempts. Please try again after 15 minutes.";
            } else {
                $error = 'Invalid password. Attempt ' . $_SESSION['login_attempts'] . ' of ' . $attempts_limit . '.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Login</h2>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="check2_admin.php" method="post">
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
