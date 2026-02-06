<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M.R.F.P.C Choir Player</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top, #1c1c3d, #000);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        h2 {
            font-weight: 700;
            margin-top: 30px;
            color: #f1f1f1;
            text-shadow: 0 2px 10px rgba(0,0,0,0.6);
        }

        /* Navbar */
        .navbar {
            background: rgba(28, 28, 61, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0,0,0,0.3);
        }
        .navbar-brand {
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* Search Bar */
        .search-bar {
            position: relative;
            max-width: 600px;
            margin: 30px auto;
        }
        .search-bar input {
            border-radius: 50px;
            padding: 12px 20px;
            font-size: 1rem;
            border: none;
            outline: none;
            width: 100%;
            box-shadow: 0 0 10px rgba(255,255,255,0.15);
        }
        .search-bar input:focus {
            box-shadow: 0 0 15px rgba(255,255,255,0.35);
        }
        .search-results {
            position: absolute;
            width: 100%;
            background: rgba(28,28,61,0.95);
            border-radius: 15px;
            margin-top: 5px;
            overflow-y: auto;
            max-height: 220px;
            display: none;
            z-index: 999;
            box-shadow: 0 0 10px rgba(0,0,0,0.4);
        }
        .search-results .list-group-item {
            background: transparent;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        .search-results .list-group-item:hover {
            background: rgba(255,255,255,0.1);
        }

        /* Music Player Card */
        .music-player {
            background: rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            margin: 40px auto;
            box-shadow: 0 0 30px rgba(0,0,0,0.5);
            text-align: center;
        }

        .album-art {
            width: 180px;
            height: 180px;
            margin: 0 auto 25px;
            background: url('disc.png') no-repeat center center;
            background-size: cover;
            border-radius: 50%;
            box-shadow: 0 0 20px rgba(255,255,255,0.2);
            animation: spin 10s linear infinite paused;
        }

        .album-art.playing {
            animation-play-state: running;
        }

        @keyframes spin {
            0% {transform: rotate(0deg);}
            100% {transform: rotate(360deg);}
        }

        #song-title {
            font-weight: 600;
            font-size: 1.3rem;
            margin-bottom: 15px;
            color: #f1f1f1;
        }

        audio {
            width: 100%;
            margin-top: 10px;
        }

        .music-controls {
            margin-top: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }

        .btn-music {
            background: linear-gradient(135deg, #6a1b9a, #4a148c);
            border: none;
            color: white;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
            transition: transform 0.2s, background 0.3s;
        }

        .btn-music:hover {
            transform: scale(1.1);
            background: linear-gradient(135deg, #8e24aa, #6a1b9a);
        }

        #volumeControl {
            width: 120px;
        }

        footer {
            text-align: center;
            color: #aaa;
            font-size: 0.9rem;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark px-3">
  <a class="navbar-brand" href="#"><i class="fa-solid fa-compact-disc"></i> Choir Player</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa-solid fa-book-open"></i> home</a></li>
      <li class="nav-item"><a class="nav-link" href="choir-music.php"><i class="fa-solid fa-video"></i> Video</a></li>
      <li class="nav-item"><a class="nav-link" href="registration.html"><i class="fa-solid fa-user"></i> Account</a></li>
      <li class="nav-item"><a class="nav-link" href="contact.php"><i class="fa-solid fa-envelope"></i> Contact</a></li>
      <li class="nav-item"><a class="nav-link" href="about.php"><i class="fa-solid fa-circle-info"></i> About</a></li>
    </ul>
  </div>
</nav>

<div class="container text-center">
  <h2>M.R.F.P.C Choir Songs</h2>

  <!-- Search -->
  <div class="search-bar">
      <input type="text" id="searchBar" placeholder="Search songs by title or album...">
      <div id="searchResults" class="search-results list-group"></div>
  </div>

  <!-- Music Player -->
  <div class="music-player">
      <?php
      $result = $conn->query("SELECT * FROM audio");
      $songs = [];
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $songs[] = $row;
          }
      }
      ?>
      <div id="song-container" style="display: none;">
          <div class="album-art" id="albumArt"></div>
          <h4 id="song-title"></h4>
          <audio id="audio-player" controls>
              <source id="audio-source" type="audio/mpeg">
          </audio>
      </div>

      <div class="music-controls">
          <button class="btn-music" id="prevBtn"><i class="fas fa-backward"></i></button>
          <button class="btn-music" id="nextBtn"><i class="fas fa-forward"></i></button>
          <input type="range" id="volumeControl" min="0" max="100" value="50">
      </div>
  </div>
</div>

<footer>
  <p>&copy; <?php echo date("Y"); ?> M.R.F.P.C Choir Library — Designed with ❤️</p>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(document).ready(function() {
    const songs = <?php echo json_encode($songs); ?>;
    let currentSongIndex = 0;
    const audioPlayer = $('#audio-player').get(0);
    const albumArt = $('#albumArt');

    function loadSong(index) {
        const song = songs[index];
        $('#song-title').text(song.album + ' - ' + song.name);
        $('#audio-source').attr('src', song.audio);
        $('#audio-player')[0].load();
        $('#song-container').fadeIn();
        audioPlayer.play();
    }

    function displaySearchResults(results) {
        const $searchResults = $('#searchResults');
        $searchResults.empty().show();
        if (results.length === 0) {
            $searchResults.append(`<div class="list-group-item text-muted">No matches found</div>`);
            return;
        }
        results.forEach(song => {
            $searchResults.append(
                `<div class="list-group-item" data-index="${song.index}">
                    <i class="fa-solid fa-music me-2"></i>${song.album} - ${song.name}
                </div>`
            );
        });
    }

    $('#searchBar').on('input', function() {
        const query = $(this).val().toLowerCase();
        const filteredSongs = songs.map((song, index) => ({ ...song, index }))
                                   .filter(song => song.name.toLowerCase().includes(query) || song.album.toLowerCase().includes(query));
        if (query.length > 0) {
            displaySearchResults(filteredSongs);
        } else {
            $('#searchResults').fadeOut();
        }
    });

    $('#searchResults').on('click', '.list-group-item', function() {
        const index = $(this).data('index');
        currentSongIndex = index;
        loadSong(index);
        $('#searchResults').fadeOut();
        $('#searchBar').val('');
    });

    $('#prevBtn').click(function() {
        if (currentSongIndex > 0) currentSongIndex--;
        else currentSongIndex = songs.length - 1;
        loadSong(currentSongIndex);
    });

    $('#nextBtn').click(function() {
        if (currentSongIndex < songs.length - 1) currentSongIndex++;
        else currentSongIndex = 0;
        loadSong(currentSongIndex);
    });

    $('#volumeControl').on('input', function() {
        audioPlayer.volume = this.value / 100;
    });

    audioPlayer.onplay = () => albumArt.addClass('playing');
    audioPlayer.onpause = () => albumArt.removeClass('playing');

    if (songs.length > 0) loadSong(currentSongIndex);
});
</script>

</body>
</html>
