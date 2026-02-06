<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Form</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        body {
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Enter Notification Details</h1>
        <?php
        // Include the database connection
        include 'db.php';

        $successMessage = '';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Get form data
            $from = $_POST['from'];
            $message = $_POST['message'];

            // Prepare and bind
            $stmt = $conn->prepare("INSERT INTO notifications (`from`, message) VALUES (?, ?)");
            $stmt->bind_param("ss", $from, $message);

            // Execute the statement
            if ($stmt->execute()) {
                $successMessage = "Notification submitted successfully!";
            } else {
                $successMessage = "Error: " . $stmt->error;
            }

            // Close connections
            $stmt->close();
            $conn->close();
        }
        ?>

        <?php if ($successMessage): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($successMessage); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="notify.php" method="post">
            <div class="mb-3">
                <label for="from" class="form-label">From:</label>
                <input type="text" class="form-control" id="from" name="from" required>
            </div>
            <div class="mb-3">
                <label for="message" class="form-label">Message:</label>
                <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js" integrity="sha384-oBqDVmMz4fnFO9c0f5dOgA0H4TtJ7E5fOcwS5jFg0Xg00SxE0czT0IJYoU6f67Xw" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.min.js" integrity="sha384-qh8P1ZI4nt2lHGsF0g6Qf5X5T95cQ1c58kI8w0n1Fg85pS4jz2wG5yK7JX6XVU" crossorigin="anonymous"></script>
</body>
</html>
