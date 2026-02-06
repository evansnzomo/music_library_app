<?php
include('db.php');

$searchTerm = '';
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $sql = "SELECT * FROM instrumentals WHERE album_name LIKE '%$searchTerm%' OR song_name LIKE '%$searchTerm%'";
} else {
    $sql = "SELECT * FROM instrumentals";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instrumentals List</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-columns {
            column-count: 1;
        }
        @media (min-width: 576px) {
            .card-columns {
                column-count: 2;
            }
        }
        @media (min-width: 768px) {
            .card-columns {
                column-count: 3;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">MusicApp</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item"><a class="nav-link" href="#">Lyrics</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Audio</a></li>
                <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Account</a></li>
            </ul>
        </div>
    </nav>

    <!-- Search -->
    <div class="container mt-4">
        <form class="form-inline mb-4" method="get" action="">
            <input class="form-control mr-sm-2" type="search" placeholder="Search by Album or Song Name" aria-label="Search" name="search" value="<?php echo $searchTerm; ?>">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>

        <!-- Instrumentals List -->
        <div class="card-columns">
            <?php
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<div class='card mb-4'>";
                    echo "<div class='card-body'>";
                    echo "<h5 class='card-title'>" . $row['song_name'] . "</h5>";
                    echo "<h6 class='card-subtitle mb-2 text-muted'>" . $row['album_name'] . "</h6>";
                    echo "<audio controls class='w-100'>";
                    echo "<source src='" . $row['instrumental_audio'] . "' type='audio/mpeg'>";
                    echo "Your browser does not support the audio element.";
                    echo "</audio>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p class='text-center'>No instrumentals found</p>";
            }
            ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$conn->close();