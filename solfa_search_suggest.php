<?php
include('db.php');

if (isset($_GET['q'])) {
    $q = $conn->real_escape_string($_GET['q']);
    $sql = "SELECT song_name, album_name FROM solfas 
            WHERE song_name LIKE '%$q%' OR album_name LIKE '%$q%' 
            LIMIT 8";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($row['song_name']) . " - " . htmlspecialchars($row['album_name']) . "</li>";
        }
    } else {
        echo "<li class='text-muted px-2'>No matches found</li>";
    }
}
$conn->close();
?>
