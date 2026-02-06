<?php
include 'db.php';
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = trim($_POST['first_name']);
    $last = trim($_POST['last_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $country = trim($_POST['country']);
    $branch = trim($_POST['branch']);
    $role = trim($_POST['role']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($first && $last && $phone && $email && $country && $branch && $role && $password && $confirm) {
        if ($password === $confirm) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users3 (first_name, last_name, phone, email, country, branch, role, password)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssssss", $first, $last, $phone, $email, $country, $branch, $role, $hashedPassword);
            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>Registration successful! <a href='login.php'>Login here</a>.</div>";
            } else {
                $message = "<div class='alert alert-danger'>Email already registered or error occurred.</div>";
            }
        } else {
            $message = "<div class='alert alert-warning'>Passwords do not match!</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please fill in all fields!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Choir Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #6a11cb, #2575fc);
      color: #fff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .form-container {
      max-width: 500px;
      margin: 50px auto;
      background: #fff;
      color: #333;
      border-radius: 10px;
      padding: 30px;
      box-shadow: 0px 5px 15px rgba(0,0,0,0.2);
    }
    .btn-primary {
      background-color: #6a11cb;
      border: none;
    }
    .btn-primary:hover {
      background-color: #2575fc;
    }
    h3 {
      color: #6a11cb;
      text-align: center;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="form-container">
  <h3>Choir Member Registration</h3>
  <?php echo $message; ?>
  <form method="POST" action="">
    <div class="row mb-3">
      <div class="col">
        <input type="text" name="first_name" class="form-control" placeholder="First Name" required>
      </div>
      <div class="col">
        <input type="text" name="last_name" class="form-control" placeholder="Last Name" required>
      </div>
    </div>
    <div class="mb-3">
      <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
    </div>
    <div class="mb-3">
      <input type="email" name="email" class="form-control" placeholder="Email Address" required>
    </div>
    <div class="mb-3">
      <input type="text" name="country" class="form-control" placeholder="Country" required>
    </div>
    <div class="mb-3">
      <input type="text" name="branch" class="form-control" placeholder="Choir Branch" required>
    </div>
    <div class="mb-3">
      <select name="role" class="form-select" required>
        <option value="">Select Role</option>
        <option value="committee">Committee</option>
        <option value="choir master">Choir Master</option>
        <option value="choir member">Choir Member</option>
      </select>
    </div>
    <div class="mb-3">
      <input type="password" name="password" class="form-control" placeholder="Password" required>
    </div>
    <div class="mb-3">
      <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" required>
    </div>
    <button type="submit" class="btn btn-primary w-100">Register</button>
    <p class="text-center mt-3">Already have an account? <a href="login.php">Login</a></p>
  </form>
</div>

</body>
</html>
