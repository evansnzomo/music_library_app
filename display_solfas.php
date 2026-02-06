<?php
include('db.php');

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if ($delete_id > 0) {
        // Delete image file as well
        $stmt = $conn->prepare("SELECT image FROM solfas WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->bind_result($image);
        $stmt->fetch();
        $stmt->close();

        if ($image && file_exists("uploads/" . $image)) {
            unlink("uploads/" . $image);
        }

        $stmt = $conn->prepare("DELETE FROM solfas WHERE id = ?");
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();
        $stmt->close();
        $success_message = "Record deleted successfully!";
    }
}

// Handle edit request
if (isset($_POST['edit_id'])) {
    $edit_id = intval($_POST['edit_id']);
    $song_name = $_POST['song_name'];
    $album_name = $_POST['album_name'];
    $solfas = $_POST['solfas'];
    $image_name = '';

    // Check if a new image was uploaded
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = "uploads/" . $image_name;
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);

        $stmt = $conn->prepare("UPDATE solfas SET song_name=?, album_name=?, solfas=?, image=? WHERE id=?");
        $stmt->bind_param("ssssi", $song_name, $album_name, $solfas, $image_name, $edit_id);
    } else {
        $stmt = $conn->prepare("UPDATE solfas SET song_name=?, album_name=?, solfas=? WHERE id=?");
        $stmt->bind_param("sssi", $song_name, $album_name, $solfas, $edit_id);
    }

    if ($stmt->execute()) {
        $success_message = "Record updated successfully!";
    } else {
        $error_message = "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch records
$result = $conn->query("SELECT id, song_name, album_name, image, solfas FROM solfas");
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Display Solfas Records</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body { background-color: #f8f9fa; }
    .card {
        margin-bottom: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .card img {
        height: 250px;
        object-fit: cover;
        border-radius: 10px 10px 0 0;
    }
    .card-title {
        color: #111;
        text-align: center;
        font-weight: bold;
    }
  </style>
</head>
<body>

<div class="container py-4">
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
                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="Solfa Image">
                    <?php endif; ?>
                    <div class="card-body text-center">
                        <h5 class="card-title"><?php echo htmlspecialchars($row['song_name']); ?></h5>
                        <p class="card-text">
                            <strong>Album:</strong> <?php echo htmlspecialchars($row['album_name']); ?><br>
                            <strong>Solfa Notes:</strong><br> <?php echo nl2br(htmlspecialchars($row['solfas'])); ?>
                        </p>
                        <form action="display_solfas.php" method="GET" style="display:inline;">
                            <input type="hidden" name="delete_id" value="<?php echo htmlspecialchars($row['id']); ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                        <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?php echo $row['id']; ?>">Edit</button>
                    </div>
                </div>
            </div>

            <!-- Edit Modal -->
            <div class="modal fade" id="editModal<?php echo $row['id']; ?>" tabindex="-1" role="dialog">
              <div class="modal-dialog" role="document">
                <div class="modal-content">
                  <form action="display_solfas.php" method="POST" enctype="multipart/form-data">
                    <div class="modal-header">
                      <h5 class="modal-title">Edit Solfa</h5>
                      <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="edit_id" value="<?php echo $row['id']; ?>">
                      <div class="form-group">
                        <label>Song Name</label>
                        <input type="text" name="song_name" class="form-control" value="<?php echo htmlspecialchars($row['song_name']); ?>" required>
                      </div>
                      <div class="form-group">
                        <label>Album Name</label>
                        <input type="text" name="album_name" class="form-control" value="<?php echo htmlspecialchars($row['album_name']); ?>" required>
                      </div>
                      <div class="form-group">
                        <label>Solfa Notes</label>
                        <textarea name="solfas" class="form-control" rows="3"><?php echo htmlspecialchars($row['solfas']); ?></textarea>
                      </div>
                      <div class="form-group">
                        <label>Upload Image (Optional)</label>
                        <input type="file" name="image" class="form-control-file" accept="image/*">
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                      <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
