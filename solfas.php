<?php
include('db.php');

// Handle search
$searchTerm = '';
if (isset($_GET['search'])) {
    $searchTerm = $_GET['search'];
    $sql = "SELECT * FROM solfas WHERE album_name LIKE '%$searchTerm%' OR song_name LIKE '%$searchTerm%' ORDER BY created_at DESC";
} else {
    $sql = "SELECT * FROM solfas ORDER BY created_at DESC";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choir Solfas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f8;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar {
            background-color: #6a1b9a !important;
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
        }
        .navbar-brand:hover, .nav-link:hover {
            color: #d1c4e9 !important;
        }
        .search-container {
            position: relative;
            max-width: 600px;
            margin: 30px auto;
        }
        .search-results {
            position: absolute;
            background: white;
            width: 100%;
            border: 1px solid #ccc;
            border-top: none;
            z-index: 1000;
            max-height: 250px;
            overflow-y: auto;
        }
        .search-results li {
            padding: 10px;
            cursor: pointer;
        }
        .search-results li:hover {
            background-color: #eee;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
        }
        .card img {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            height: 220px;
            object-fit: cover;
        }
        .card-title {
            font-weight: 600;
            color: #2c3e50;
        }
        .card-subtitle {
            color: #6c757d;
        }
        .container h2 {
            color: #6a1b9a;
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">MusicApp</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon text-white"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Lyrics</a></li>
                <li class="nav-item"><a class="nav-link" href="display-music.php">Audio</a></li>
                <li class="nav-item"><a class="nav-link" href="videos.php">Videos</a></li>
                <li class="nav-item"><a class="nav-link" href="notifications.php">Notices</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link" href="registration.html">Account</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Search -->
<div class="search-container">
    <form method="get" action="">
        <input type="text" class="form-control" id="searchInput" name="search" placeholder="Search for a song or album..." autocomplete="off" value="<?php echo htmlspecialchars($searchTerm); ?>">
        <ul id="suggestions" class="search-results list-unstyled"></ul>
    </form>
</div>

<!-- Solfas -->
<div class="container">
    <h2>Choir Solfas Collection</h2>
    <div class="row">
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='col-md-4 mb-4'>";
                echo "  <div class='card'>";
                echo "      <img src='" . htmlspecialchars($row['image']) . "' alt='Solfa Image'>";
                echo "      <div class='card-body'>";
                echo "          <h5 class='card-title'>" . htmlspecialchars($row['song_name']) . "</h5>";
                echo "          <h6 class='card-subtitle mb-2'>" . htmlspecialchars($row['album_name']) . "</h6>";
                echo "          <p class='card-text'>" . nl2br(htmlspecialchars($row['solfas'])) . "</p>";
                echo "      </div>";
                echo "  </div>";
                echo "</div>";
            }
        } else {
            echo "<p class='text-center text-muted'>No solfas found.</p>";
        }
        ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    $('#searchInput').on('input', function() {
        const query = $(this).val();
        if (query.length > 1) {
            $.ajax({
                url: 'solfa_search_suggest.php',
                type: 'GET',
                data: { q: query },
                success: function(data) {
                    $('#suggestions').html(data).show();
                }
            });
        } else {
            $('#suggestions').hide();
        }
    });

    $(document).on('click', '#suggestions li', function() {
        $('#searchInput').val($(this).text());
        $('#suggestions').hide();
    });

    $(document).click(function(e) {
        if (!$(e.target).closest('.search-container').length) {
            $('#suggestions').hide();
        }
    });
});
</script>

</body>
</html>

<?php $conn->close(); ?>
