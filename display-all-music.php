<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Player</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #2c3e50;
            color: #ecf0f1;
        }
        .container {
            margin-top: 50px;
        }
        .music-player {
            background-color: #34495e;
            padding: 20px;
            border-radius: 10px;
        }
        .music-controls {
            margin-top: 20px;
        }
        .btn-primary {
            background-color: #6a1b9a;
            border-color: #6a1b9a;
        }
        .btn-primary:hover {
            background-color: #4a148c;
            border-color: #4a148c;
        }
        .album-art {
            width: 150px;
            height: 150px;
            background: url('disc.png') no-repeat center center;
            background-size: cover;
            border-radius: 50%;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">M.R.F.P.C songs</h2>
        <div class="row">
            <div class="col-md-12">
                <div class="music-player text-center">
                    <?php
                    $result = $conn->query("SELECT * FROM audio");
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                           
                            echo '<div class="album-art"></div>';
                            echo '<h4>'.$row['album'].' - '.$row['name'].'</h4>';
                            echo '<audio controls style="width: 100%;">
                                    <source src="'.$row['audio'].'" type="audio/mpeg">
                                    Your browser does not support the audio element.
                                  </audio>';
                            echo '</div>';
                        }
                    } else {
                        echo '<p>No songs found.</p>';
                    }
                    ?>
                    <div class="music-controls">
                        <button class="btn btn-primary" id="prevBtn">Previous</button>
                        <button class="btn btn-primary" id="nextBtn">Next</button>
                        <button class="btn btn-primary" id="lyricsBtn">Switch to Lyrics</button>
                        <button class="btn btn-primary" id="videoBtn">Switch to Video</button>
                        <input type="range" id="volumeControl" min="0" max="100" value="50">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script>
        $(document).ready(function() {
            let currentSong = 0;
            const songs = $('.song');
            const audioElement = $('audio').get(0);

            function loadSong(index) {
                const song = $(songs[index]);
                $('audio').attr('src', song.data('audio'));
                $('.album-art').css('background-image', 'url(disc.png)');
                song.find('audio')[0].play();
            }

            $('#prevBtn').click(function() {
                if (currentSong > 0) {
                    currentSong--;
                    loadSong(currentSong);
                }
            });

            $('#nextBtn').click(function() {
                if (currentSong < songs.length - 1) {
                    currentSong++;
                    loadSong(currentSong);
                }
            });

            $('#lyricsBtn').click(function() {
                alert('Switching to lyrics view is not implemented yet.');
            });

            $('#videoBtn').click(function() {
                alert('Switching to video view is not implemented yet.');
            });

            $('#volumeControl').on('input', function() {
                audioElement.volume = this.value / 100;
            });

            loadSong(currentSong);
        });
    </script>
</body>
</html>