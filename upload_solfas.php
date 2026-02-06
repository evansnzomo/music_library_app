<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $song_name = trim($_POST['song_name']);
    $album_name = trim($_POST['album_name']);
    $solfas = trim($_POST['solfas']);
    $image = '';

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/solfas/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageName = basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . time() . "_" . $imageName;
        $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        // Allow only image formats
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                $image = $targetFilePath;
            } else {
                $error_message = "Failed to upload image.";
            }
        } else {
            $error_message = "Invalid image type. Only JPG, JPEG, PNG, GIF allowed.";
        }
    }

    // Insert into database
    if (empty($error_message)) {
        $stmt = $conn->prepare("INSERT INTO solfas (song_name, album_name, image, solfas) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $song_name, $album_name, $image, $solfas);

        if ($stmt->execute()) {
            $success_message = "Solfa uploaded successfully!";
        } else {
            $error_message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Solfas</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .container {
            max-width: 600px;
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 60px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <h3 class="text-center mb-4">Upload New Solfa</h3>

        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <form action="upload_solfas.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="song_name">Song Name</label>
                <input type="text" class="form-control" id="song_name" name="song_name" required>
            </div>
            <div class="form-group">
                <label for="album_name">Album Name</label>
                <input type="text" class="form-control" id="album_name" name="album_name" required>
            </div>
            <div class="form-group">
                <label for="image">Solfa Image (JPG, PNG, GIF)</label>
                <input type="file" class="form-control-file" id="image" name="image" required>
            </div>
            <div class="form-group">
                <label for="solfas">Additional Notes (Optional)</label>
                <textarea class="form-control" id="solfas" name="solfas" rows="5" placeholder="Enter any extra solfa details or notes"></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Upload Solfa</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
