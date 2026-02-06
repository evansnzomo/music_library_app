<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Videos</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Upload Videos</h2>
    <form action="uploadV.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="album_name">Album Name</label>
            <input type="text" class="form-control" id="album_name" name="album_name" required>
        </div>
        <div class="form-group">
            <label for="videos">Select Videos (You can select up to 10 videos)</label>
            <input type="file" class="form-control-file" id="videos" name="videos[]" accept="video/*" multiple required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Upload</button>
    </form>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>