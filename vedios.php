<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Videos</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .video-container {
            margin-top: 50px;
        }
        .video-card {
            margin-bottom: 30px;
            border: 1px solid #e3e6f0;
            border-radius: 10px;
            background-color: #ffffff;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .video-card img {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }
        .video-card-body {
            padding: 15px;
        }
        .video-title {
            font-size: 1.25rem;
            color: #4e73df;
            font-weight: bold;
        }
        .video-description {
            font-size: 1rem;
            color: #6c757d;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container video-container">
    <div class="row">
        <div class="col-12 text-center">
            <h1>Latest Videos</h1>
        </div>
    </div>
    <div class="row">
        <?php
        // Your YouTube API key and channel ID
        $apiKey = 'AIzaSyAN-akwtqy_y3kmu9nTLeW159d3MYumGnU'; // Replace with your actual API key
        $channelId = 'YOUR_CHANNEL_ID'; // Replace with your channel ID

        // YouTube API URL
        $apiUrl = "https://www.googleapis.com/youtube/v3/search?key={$apiKey}&channelId={$channelId}&part=snippet,id&order=date&maxResults=9";

        // Fetch the API data
        $response = file_get_contents($apiUrl);
        $data = json_decode($response, true);

        if (isset($data['items'])) {
            foreach ($data['items'] as $item) {
                if (isset($item['id']['videoId'])) {
                    $videoId = $item['id']['videoId'];
                    $title = $item['snippet']['title'];
                    $description = substr($item['snippet']['description'], 0, 100) . '...'; // Shorten description to 100 characters
                    $thumbnail = $item['snippet']['thumbnails']['high']['url'];
                    ?>
                    <div class="col-md-4">
                        <div class="card video-card">
                            <img class="card-img-top" src="<?php echo $thumbnail; ?>" alt="Video thumbnail">
                            <div class="card-body video-card-body">
                                <h5 class="card-title video-title"><?php echo $title; ?></h5>
                                <p class="card-text video-description"><?php echo $description; ?></p>
                                <a href="https://www.youtube.com/watch?v=<?php echo $videoId; ?>" target="_blank" class="btn btn-primary">Watch Video</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
        } else {
            echo "<p>No videos found.</p>";
        }
        ?>
    </div>
</div>

<!-- Bootstrap JS and dependencies (optional) -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>