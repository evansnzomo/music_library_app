<?php
include 'db.php';
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 50px;
        }
        .card {
            padding: 20px;
            border-radius: 10px;
        }
        .btn-custom {
            width: 100%;
            margin-top: 10px;
        }
    </style>

<body>
    <div class="container">
        <div class="card shadow">
            <div class="card-body">
                <h2 class="card-title">Welcome!</h2>
                <p class="card-text">You are now logged in. Thank you for being a valued user.</p>
                <p class="card-text">For any issues or if you forget your password, please <a href="https://wa.me/254720802310">contact the admin</a>.</p>
                <div class="d-grid gap-2 d-md-block">
                    <a href="my-account.php"   class="btn btn-primary btn-custom">View My Account</a>
                    <a href="choir-music.php" class="btn btn-secondary btn-custom">Videos</a>
                    <a href="display-music.php" class="btn btn-secondary btn-custom">Audios</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
