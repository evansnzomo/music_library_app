<?php
include 'db.php';

// Fetch the audio and lyrics data (assuming you have a way to identify the song, e.g., by ID)
$song_id = $_GET['id'];

$audio_query = "SELECT album, name, audio FROM audio WHERE id = ?";
$lyrics_query = "SELECT lyrics FROM lyric WHERE song_id = ?";

$audio_stmt = $conn->prepare($audio_query);
$audio_stmt->bind_param("i", $song_id);
$audio_stmt->execute();
$audio_result = $audio_stmt->get_result()->fetch_assoc();

$lyrics_stmt = $conn->prepare($lyrics_query);
$lyrics_stmt->bind_param("i", $song_id);
$lyrics_stmt->execute();
$lyrics_result = $lyrics_stmt->get_result()->fetch_assoc();

$conn->close();

$audio_path = $audio_result['audio'];
$lyrics = $lyrics_result['lyrics'];

echo json_encode([
    'album' => $audio_result['album'],
    'name' => $audio_result['name'],
    'audio' => $audio_path,
    'lyrics' => $lyrics
]);
?>