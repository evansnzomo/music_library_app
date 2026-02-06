<?php
// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['youtube_url'])) {
    $youtubeUrl = trim($_POST['youtube_url']);
    
    // Validate YouTube URL
    if (filter_var($youtubeUrl, FILTER_VALIDATE_URL) && preg_match('/youtube\.com|youtu\.be/i', $youtubeUrl)) {
        // Generate a random filename
        $outputFileName = 'youtube_audio_' . uniqid() . '.mp3';
        $outputPath = __DIR__ . '/downloads/' . $outputFileName;
        
        // Ensure 'downloads' directory exists
        if (!is_dir(__DIR__ . '/downloads')) {
            mkdir(__DIR__ . '/downloads', 0755, true);
        }
        
        // Command to convert YouTube video to MP3 using yt-dlp (recommended) or youtube-dl
        $command = "yt-dlp -x --audio-format mp3 -o '" . $outputPath . "' '" . escapeshellarg($youtubeUrl) . "' 2>&1";
        
        // Execute the command
        exec($command, $output, $returnCode);
        
        if ($returnCode === 0 && file_exists($outputPath)) {
            // Force download the MP3 file
            header('Content-Type: audio/mpeg');
            header('Content-Disposition: attachment; filename="' . basename($outputPath) . '"');
            header('Content-Length: ' . filesize($outputPath));
            readfile($outputPath);
            
            // Delete the file after download (optional)
            unlink($outputPath);
            exit;
        } else {
            $error = "Failed to convert YouTube video to MP3. Error: " . implode("\n", $output);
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouTube to MP3 Converter</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
        .container { background: #f9f9f9; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        input[type="text"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #ff0000; color: white; border: none; padding: 10px 15px; border-radius: 4px; cursor: pointer; }
        button:hover { background: #cc0000; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h1>YouTube to MP3 Converter</h1>
        <p>Paste a YouTube link below to convert it to MP3 audio.</p>
        
        <?php if (isset($error)): ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <input type="text" name="youtube_url" placeholder="https://www.youtube.com/watch?v=..." required>
            <button type="submit">Convert to MP3</button>
        </form>
    </div>
</body>
</html>