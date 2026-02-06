<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: admin_login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media Management</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #1c1c3c;
            color: #ffffff;
        }
        .container {
            margin-top: 50px;
        }
        .btn-custom {
            background-color: #87CEEB;
            border: none;
        }
        .btn-custom:hover {
            background-color: #5a0ca0;
        }
        .btn-container {
            margin-bottom: 20px;
        }
        .btn-container .btn {
            width: 100%;
            margin-bottom: 20px;
        }
        .card-custom {
            background-color: #282852;
            border: none;
        }
        .card-custom .card-header, .card-custom .card-body {
            color: #ffffff;
        }
    </style>
</head>
<body>

<div class="container">
    <h1 class="text-center">Media Management</h1>

    <div class="card card-custom">
        <div class="card-header text-center">
            Add Media
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 btn-container">
                    <a href="upload-audio.php" class="btn btn-custom">Add Audio</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href="upload-lyric.php" class="btn btn-custom">Add Lyric</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href="upload.php" class="btn btn-custom">Add Video</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href="edit-options.html" class="btn btn-custom">edit items</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href=" upload_harmony.php" class="btn btn-custom">Add harmony</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href="upload_solfas.php" class="btn btn-custom">Add solfas</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href="upload_instrumentals.php" class="btn btn-custom">Add instrumentals</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href="messeges.php" class="btn btn-custom">view messeges</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <h1 class="text-center">user Management</h1>

    <div class="card card-custom">
        <div class="card-header text-center">
            manage all users
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 btn-container">
                    <a href="users.php" class="btn btn-custom">view all users</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href="users.php" class="btn btn-custom">discharge users</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href="choir_masters.php" class="btn btn-custom">choir masters</a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href="users.php" class="btn btn-custom">    </a>
                </div>
                <div class="col-md-4 btn-container">
                    <a href=" " class="btn btn-custom">    </a>
                </div>
            </div>
        </div>
    </div>
</div>




<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
