<?php
include 'db.php';
if (isset($_POST['query'])) {
    $query = $_POST['query'];
    $sql = "SELECT name FROM lyric WHERE name LIKE '%$query%' OR album LIKE '%$query%' LIMIT 6";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '<div class="suggestion-item">' . htmlspecialchars($row['name']) . '</div>';
        }
    } else {
        echo '<div class="suggestion-item text-muted">No matches found</div>';
    }
}
?>
