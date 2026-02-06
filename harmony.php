<?php
include('db.php');

$searchTerm = '';
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $sql = "SELECT * FROM harmony WHERE album LIKE '%$searchTerm%' OR song_name LIKE '%$searchTerm%'";
} else {
    $sql = "SELECT * FROM harmony";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harmony List</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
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
                <li class="nav-item"><a class="nav-link" href="index.php">Lyrics</a></li>
                <li class="nav-item"><a class="nav-link" href="display-music.php">Audio</a></li>
                <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="registration.php">Account</a></li>
            </ul>
        </div>
    </nav>

    <!-- Search -->
    <div class="container mt-4">
        <form class="form-inline mb-4" method="get" action="">
            <input class="form-control mr-sm-2" type="search" placeholder="Search by Album or Song Name" aria-label="Search" name="search" value="<?php echo $searchTerm; ?>">
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form>

        <!-- Harmony List -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">Song Name</th>
                        <th scope="col">Album</th>
                        <th scope="col">Soprano</th>
                        <th scope="col">Alto</th>
                        <th scope="col">Tenor</th>
                        <th scope="col">Bass</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['song_name'] . "</td>";
                            echo "<td>" . $row['album'] . "</td>";
                            echo "<td><audio controls><source src='" . $row['soprano'] . "' type='audio/mpeg'></audio></td>";
                            echo "<td><audio controls><source src='" . $row['alto'] . "' type='audio/mpeg'></audio></td>";
                            echo "<td><audio controls><source src='" . $row['tenor'] . "' type='audio/mpeg'></audio></td>";
                            echo "<td><audio controls><source src='" . $row['bass'] . "' type='audio/mpeg'></audio></td>";
                            echo "<td><a href='" . $row['soprano'] . "' download class='btn btn-primary btn-sm'>Download</a> ";
                            echo "<a href='#' class='btn btn-secondary btn-sm'>Save</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>No harmonies found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$conn->close();