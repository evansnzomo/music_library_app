<?php
include('db.php');

// Initialize search variables
$search = '';
$sql = "SELECT * FROM audio1";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $search = mysqli_real_escape_string($conn, $_POST['search']);
    $sql = "SELECT * FROM audio1 WHERE album LIKE '%$search%' OR name LIKE '%$search%'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Videos</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 20px;
        }
        .card {
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px 0px #0000001a;
        }
        .video-container {
            margin-bottom: 20px;
        }
        .navbar {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">vedios</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Lyrics</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="display-music.php">Audio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="registration.html">Account</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <form method="post" action="">
            <div class="form-group">
                <input type="text" class="form-control" name="search" placeholder="Search by album name or song name" value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <div class="row">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="col-md-4 video-container">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($row['album']) ?></h5>
                                <p class="card-text"><strong>Song Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
                                <video width="100%" controls>
                                    <source src="<?= htmlspecialchars($row['video']) ?>" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                                <a href="<?= htmlspecialchars($row['video']) ?>" download class="btn btn-primary btn-block mt-2">Download</a>
                                <button class="btn btn-secondary btn-block mt-2" onclick="saveVideo('<?= $row['album'] ?>', '<?= $row['name'] ?>', '<?= $row['video'] ?>')">Save</button>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>

<div>
<iframe width="560" height="315" src="https://www.youtube.com/embed/iMGgVGpSe4g?si=oIVuNeqTeFuOTffL" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>

</div>


            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info" role="alert">
                        No videos found.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function saveVideo(album, songName, video) {
            // For demonstration purposes, we'll just alert the details.
            // In a real application, you might save these details to a user's playlist or favorites.
            alert('Video Saved:\nAlbum: ' + album + '\nName: ' + Name + '\nVideo: ' + video);
        }
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>