<?php
include('db.php');

$success_message = "";
$error_message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $song_name = trim($_POST['song_name']);
    $album_name = trim($_POST['album_name']);
    $solfas = trim($_POST['solfas']);
    $image_name = "";

    // Validate fields
    if (!empty($song_name) && !empty($album_name) && !empty($_FILES["image"]["name"])) {

        // Create uploads folder if not exists
        if (!file_exists("uploads")) {
            mkdir("uploads", 0777, true);
        }

        // Handle image upload
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = "uploads/" . $image_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Allowed image types
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                // Save to database
                $stmt = $conn->prepare("INSERT INTO solfas (song_name, album_name, image, solfas) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $song_name, $album_name, $image_name, $solfas);

                if ($stmt->execute()) {
                    $success_message = "🎵 Solfa added successfully!";
                } else {
                    $error_message = "Database error: " . $stmt->error;
                }

                $stmt->close();
            } else {
                $error_message = "Error uploading image file.";
            }
        } else {
            $error_message = "Invalid image format. Only JPG, PNG, GIF allowed.";
        }
    } else {
        $error_message = "Please fill all required fields and upload an image.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Solfa Record</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f7f8fa;
        }
        .container {
            max-width: 600px;
            background: white;
            margin-top: 60px;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        h3 {
            text-align: center;
            color: #222;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .form-group label {
            font-weight: 600;
        }
        .btn-primary {
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            background: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .alert {
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h3>🎶 Add New Solfa</h3>

    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form action="add_solfas.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="song_name">Song Name</label>
            <input type="text" name="song_name" id="song_name" class="form-control" placeholder="Enter song name" required>
        </div>

        <div class="form-group">
            <label for="album_name">Album Name</label>
            <input type="text" name="album_name" id="album_name" class="form-control" placeholder="Enter album name" required>
        </div>

        <div class="form-group">
            <label for="solfas">Solfa Notes (optional)</label>
            <textarea name="solfas" id="solfas" class="form-control" rows="3" placeholder="Type solfa notes here..."></textarea>
        </div>

        <div class="form-group">
            <label for="image">Upload Solfa Image</label>
            <input type="file" name="image" id="image" class="form-control-file" accept="image/*" required>
        </div>

        <button type="submit" class="btn btn-primary mt-2">Add Solfa</button>
    </form>

    <div class="text-center mt-4">
        <a href="display_solfas.php" class="btn btn-secondary btn-sm">View All Solfas</a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
