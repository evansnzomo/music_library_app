<?php
include 'db.php';

// Handle search query
$searchQuery = "";
if (isset($_POST['search'])) {
    $searchQuery = $_POST['search'];
}

$sql = "SELECT album, name, lyrics FROM lyric WHERE album LIKE '%$searchQuery%' OR name LIKE '%$searchQuery%'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MRFPC Choir Songs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Libre+Baskerville&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #e0e7ff, #fff);
            font-family: 'Poppins', sans-serif;
            color: #222;
            min-height: 100vh;
        }

        header {
            text-align: center;
            padding: 40px 20px 20px;
        }

        header h1 {
            font-weight: 700;
            color: #1c1c3d;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.15);
        }

        /* Icon Menu */
        .icon-menu {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
        }

        .icon-item {
            background-color: #1c1c3d;
            color: white;
            width: 120px;
            height: 110px;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s, background 0.3s;
            text-decoration: none;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .icon-item:hover {
            transform: translateY(-5px);
            background-color: #343a6d;
        }

        .icon-item i {
            font-size: 26px;
            margin-bottom: 8px;
        }

        @media (max-width: 768px) {
            .icon-item {
                width: 42%;
            }
        }

        .search-bar {
            max-width: 600px;
            margin: 0 auto 30px;
            position: relative;
        }

        .search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            z-index: 1000;
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            display: none;
        }

        .search-suggestions div {
            padding: 10px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .search-suggestions div:hover {
            background: #f0f0f0;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background: #fff;
            margin-bottom: 25px;
        }

        .card-body {
            text-align: center;
        }

        .card-title {
            color: #1c1c3d;
            font-weight: 600;
        }

        .card-text {
            font-family: 'Libre Baskerville', serif;
            font-size: 1.1rem;
            color: #000;
            line-height: 1.9;
            text-align: center;
        }

        .footer {
            text-align: center;
            padding: 15px;
            color: #777;
            font-size: 0.9rem;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<header>
    <h1><i class="fa-solid fa-music"></i> MRFPC Choir Library</h1>
</header>

<!-- Icon Navigation (8 items only) -->
<div class="icon-menu">
    <a href="registration.html" class="icon-item"><i class="fa-solid fa-user-plus"></i><span>Register</span></a>
    <a href="index.php" class="icon-item"><i class="fa-solid fa-book-open"></i><span>Lyrics</span></a>
    <a href="harmony.php" class="icon-item"><i class="fa-solid fa-compact-disc"></i><span>Harmony</span></a>
    <a href="instrumentals.php" class="icon-item"><i class="fa-solid fa-drum"></i><span>Instrumentals</span></a>
    <a href="display_notifications.php" class="icon-item"><i class="fa-solid fa-bell"></i><span>Notices</span></a>
    <a href="solfas.php" class="icon-item"><i class="fa-solid fa-music"></i><span>Solfas</span></a>
    <a href="display-music.php" class="icon-item"><i class="fa-solid fa-headphones"></i><span>Audio</span></a>
    <a href="#" class="icon-item" data-bs-toggle="modal" data-bs-target="#moreModal"><i class="fa-solid fa-ellipsis-h"></i><span>More</span></a>
</div>

<!-- "More" Modal -->
<div class="modal fade" id="moreModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title">More Options</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center">
        <div class="d-grid gap-2">
            <a href="about.html" class="btn btn-outline-dark"><i class="fa-solid fa-info-circle"></i> About</a>
            <a href="choir-music.php" class="btn btn-outline-dark"><i class="fa-solid fa-video"></i> Video</a>
            <a href="contact.php" class="btn btn-outline-dark"><i class="fa-solid fa-envelope"></i> Contact</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Search bar -->
<div class="container">
    <form method="post" class="search-bar">
        <div class="input-group">
            <input type="text" name="search" id="searchInput" class="form-control rounded-pill" placeholder="Search songs by album or name..." value="<?php echo htmlspecialchars($searchQuery); ?>" autocomplete="off">
            <button class="btn btn-dark rounded-pill ms-2 px-4" type="submit"><i class="fa fa-search"></i></button>
        </div>
        <div class="search-suggestions" id="suggestionsBox"></div>
    </form>

    <?php
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo '<div class="card p-4">';
            echo '  <h4 class="card-title"><i class="fa-solid fa-music"></i> ' . htmlspecialchars($row['name']) . '</h4>';
            echo '  <h6 class="card-subtitle mb-3 text-muted">Album: ' . htmlspecialchars($row['album']) . '</h6>';
            echo '  <p class="card-text">' . nl2br(htmlspecialchars($row['lyrics'])) . '</p>';
            echo '</div>';
        }
    } else {
        echo '<p class="text-center text-muted mt-4">No results found.</p>';
    }
    ?>
</div>

<div class="footer">
    <p>&copy; <?php echo date("Y"); ?> MRFPC Choir Library | Designed with ❤️</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
// AJAX Live Search Suggestions
$(document).ready(function() {
    $("#searchInput").on("keyup", function() {
        let query = $(this).val();
        if (query.length > 0) {
            $.ajax({
                url: "search_suggestions.php",
                method: "POST",
                data: {query: query},
                success: function(data) {
                    $("#suggestionsBox").html(data).fadeIn();
                }
            });
        } else {
            $("#suggestionsBox").fadeOut();
        }
    });

    $(document).on("click", ".suggestion-item", function() {
        $("#searchInput").val($(this).text());
        $("#suggestionsBox").fadeOut();
    });
});
</script>

</body>
</html>

<?php $conn->close(); ?>
