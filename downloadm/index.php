<?php
$downloadReady = false;
$downloadFile = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['youtube_url'])) {
    $youtubeUrl = trim($_POST['youtube_url']);

    if (filter_var($youtubeUrl, FILTER_VALIDATE_URL) && preg_match('/youtube\.com|youtu\.be/i', $youtubeUrl)) {
        $outputFileName = 'youtube_audio_' . uniqid() . '.mp3';
        $outputDir = __DIR__ . '/downloads';
        $outputPath = $outputDir . '/' . $outputFileName;

        if (!is_dir($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        $batPath = __DIR__ . DIRECTORY_SEPARATOR . 'convert.bat';
        $command = '"' . $batPath . '" ' . escapeshellarg($youtubeUrl) . ' ' . escapeshellarg($outputPath) . ' 2>&1';

        exec($command, $output, $returnCode);

        if ($returnCode === 0 && file_exists($outputPath)) {
            $downloadReady = true;
            $downloadFile = 'downloads/' . basename($outputPath); // Relative path for link
        } else {
            $error = "Conversion failed. Details:<br>" . implode("<br>", $output);
        }
    } else {
        $error = "Invalid YouTube URL!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>YouTube to MP3 Converter</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
        .container { background: #f9f9f9; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        input[type="text"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #ff0000; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
        button:hover { background: #cc0000; }
        .error { color: red; }
        .success { color: green; }
        .loading { color: blue; }
        .hidden { display: none; }
        a.download-link {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background: green;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a.download-link:hover {
            background: darkgreen;
        }
    </style>
    <script>
        function showLoading() {
            document.getElementById('loading').classList.remove('hidden');
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>YouTube to MP3 Converter</h1>
        <p>Paste a YouTube link below to convert it to MP3 audio.</p>

        <?php if (!empty($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if ($downloadReady): ?>
            <p class="success">✅ Conversion successful!</p>
            <a class="download-link" href="<?php echo htmlspecialchars($downloadFile); ?>" download>Click here to save MP3 to your device</a>
        <?php else: ?>
            <form method="POST" onsubmit="showLoading()">
                <input type="text" name="youtube_url" placeholder="https://www.youtube.com/watch?v=..." required>
                <button type="submit">Convert to MP3</button>
                <p id="loading" class="loading hidden">⏳ Downloading and converting... Please wait...</p>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
