<?php
include('db.php');

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    
    if ($delete_id > 0) {
        $stmt = $conn->prepare("DELETE FROM harmony WHERE id = ?");
        $stmt->bind_param("i", $delete_id);

        if ($stmt->execute()) {
            $success_message = "Record deleted successfully!";
        } else {
            $error_message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Handle edit request
if (isset($_POST['edit_id'])) {
    $edit_id = intval($_POST['edit_id']);
    $song_name = $_POST['song_name'];
    $album = $_POST['album'];
    $soprano = $_POST['soprano'];
    $tenor = $_POST['tenor'];
    $alto = $_POST['alto'];
    $bass = $_POST['bass'];
    $solo1 = $_POST['solo1'];
    $solo2 = $_POST['solo2'];

    if ($edit_id > 0) {
        $stmt = $conn->prepare("UPDATE harmony SET song_name = ?, album = ?, soprano = ?, tenor = ?, alto = ?, bass = ?, solo1 = ?, solo2 = ? WHERE id = ?");
        $stmt->bind_param("ssssssssi", $song_name, $album, $soprano, $tenor, $alto, $bass, $solo1, $solo2, $edit_id);

        if ($stmt->execute()) {
            $success_message = "Record updated successfully!";
        } else {
            $error_message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Fetch records
$result = $conn->query("SELECT id, song_name, album, soprano, tenor, alto, bass, solo1, solo2 FROM harmony");

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Harmony Records</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="bg-light">

    <div class="container">
        <?php if (!empty($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (!empty($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="row">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['song_name']); ?></h5>
                            <p class="card-text">
                                <strong>Album:</strong> <?php echo htmlspecialchars($row['album']); ?><br>
                                <strong>Soprano:</strong> <?php echo htmlspecialchars($row['soprano']); ?><br>
                                <strong>Tenor:</strong> <?php echo htmlspecialchars($row['tenor']); ?><br>
                                <strong>Alto:</strong> <?php echo htmlspecialchars($row['alto']); ?><br>
                                <strong>Bass:</strong> <?php echo htmlspecialchars($row['bass']); ?><br>
                                <strong>Solo 1:</strong> <?php echo htmlspecialchars($row['solo1']); ?><br>
                                <strong>Solo 2:</strong> <?php echo htmlspecialchars($row['solo2']); ?>
                            </p>
                            <form action="edit_harmony.php" method="GET" style="display:inline;">
                                <input type="hidden" name="delete_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                            <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?php echo htmlspecialchars($row['id']); ?>">Edit</button>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal<?php echo htmlspecialchars($row['id']); ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel">Edit Record</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form action="edit_harmony.php" method="POST">
                                            <div class="modal-body">
                                                <input type="hidden" name="edit_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                                                <div class="form-group">
                                                    <label for="song_name">Song Name</label>
                                                    <input type="text" class="form-control" id="song_name" name="song_name" value="<?php echo htmlspecialchars($row['song_name']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="album">Album</label>
                                                    <input type="text" class="form-control" id="album" name="album" value="<?php echo htmlspecialchars($row['album']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="soprano">Soprano</label>
                                                    <input type="text" class="form-control" id="soprano" name="soprano" value="<?php echo htmlspecialchars($row['soprano']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="tenor">Tenor</label>
                                                    <input type="text" class="form-control" id="tenor" name="tenor" value="<?php echo htmlspecialchars($row['tenor']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="alto">Alto</label>
                                                    <input type="text" class="form-control" id="alto" name="alto" value="<?php echo htmlspecialchars($row['alto']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="bass">Bass</label>
                                                    <input type="text" class="form-control" id="bass" name="bass" value="<?php echo htmlspecialchars($row['bass']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="solo1">Solo 1</label>
                                                    <input type="text" class="form-control" id="solo1" name="solo1" value="<?php echo htmlspecialchars($row['solo1']); ?>">
                                                </div>
                                                <div class="form-group">
                                                    <label for="solo2">Solo 2</label>
                                                    <input type="text" class="form-control" id="solo2" name="solo2" value="<?php echo htmlspecialchars($row['solo2']); ?>">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
