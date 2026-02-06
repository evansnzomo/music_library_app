<?php
session_start();

// Database connection
$servername = "localhost";
$username = "evans";
$password = "YES";
$dbname = "music_player"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize attempt counter if not set
if (!isset($_SESSION['attempt'])) {
    $_SESSION['attempt'] = 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $input_username = $_POST['username'];
    $input_password = $_POST['password'];

    $sql = "SELECT * FROM admin WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $input_username, $input_password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['attempt'] = 0; // Reset attempt counter on success
        echo "<div class='alert alert-success'>Login successful. Redirecting to admin page...</div>";
        header("refresh:2;url=admin.php");
    } else {
        $_SESSION['attempt'] += 1;
        if ($_SESSION['attempt'] > 5) {
            echo "<div class='alert alert-danger'>Too many failed attempts. You will be dismissed from the page.</div>";
            header("refresh:2;url=index.php");
        } else {
            echo "<div class='alert alert-danger'>Invalid username or password. Attempts: " . $_SESSION['attempt'] . "</div>";
        }
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="text-center mt-5">Admin Login</h2>
            <form method="POST" action="check_admin.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>