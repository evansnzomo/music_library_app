<?php
session_start();
include 'db.php';

// If already logged in — redirect to dashboard
if (isset($_SESSION['user_id'])) {
    redirectUser($_SESSION['role']);
}

function redirectUser($role) {
    if ($role == 'choir_master' || $role == 'admin') {
        header("Location: admin.php");
    } elseif ($role == 'committee') {
        header("Location: committee_dashboard.php");
    }
    elseif ($role == 'choir master') {
        header("Location: choirmaster_dashboard.php");
    } else {
        header("Location: member_dashboard.php");
    }
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users3 WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Save user session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['branch'] = $user['branch'];
            $_SESSION['name'] = $user['first_name'] . " " . $user['last_name'];

            redirectUser($user['role']);
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "No user found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Choir Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(120deg, #f8f9fa, #d6e4ff);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.card {
    border-radius: 20px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}
</style>
</head>
<body>
<div class="container">
    <div class="card p-4 col-md-6 mx-auto">
        <h3 class="text-center mb-4">Choir Login</h3>
        <?php if($message): ?>
            <div class="alert alert-danger"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required placeholder="Enter email">
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
            <div class="text-center mt-3">
                <a href="register.php">Don’t have an account? Register</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
