<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upload Successful</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #0d6efd, #6610f2);
      color: white;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
    }
    .success-card {
      background: white;
      color: #333;
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.2);
      text-align: center;
      padding: 40px;
      max-width: 500px;
      animation: fadeIn 1s ease;
    }
    @keyframes fadeIn {
      from {opacity: 0; transform: scale(0.9);}
      to {opacity: 1; transform: scale(1);}
    }
    .success-icon {
      font-size: 80px;
      color: #28a745;
      margin-bottom: 20px;
      animation: pop 0.5s ease;
    }
    @keyframes pop {
      0% {transform: scale(0);}
      70% {transform: scale(1.2);}
      100% {transform: scale(1);}
    }
    .btn-custom {
      border-radius: 50px;
      margin: 5px;
      font-weight: 500;
    }
  </style>
</head>
<body>

  <div class="success-card">
    <i class="fa-solid fa-circle-check success-icon"></i>
    <h2>Upload Successful!</h2>
    <p>Your file has been uploaded successfully. Thank you for your contribution to the choir collection 🎶</p>
    
    <div class="mt-4">
      <a href="upload-lyric.php" class="btn btn-outline-primary btn-custom">
        <i class="fa-solid fa-music"></i> Upload Lyrics
      </a>
      <a href="upload_solfas.php" class="btn btn-outline-success btn-custom">
        <i class="fa-solid fa-microphone"></i> Upload Solfas
      </a>
      <a href="upload_videos.php" class="btn btn-outline-danger btn-custom">
        <i class="fa-solid fa-video"></i> Upload Videos
      </a>
      <a href="upload-audio.php" class="btn btn-outline-danger btn-custom">
        <i class="fa-solid fa-audio"></i> Upload Audios
      </a>
      <a href="upload_harmony.php" class="btn btn-outline-warning btn-custom">
        <i class="fa-solid fa-headphones"></i> Upload Harmony
      </a>
      <a href="upload_instrumentals.php" class="btn btn-outline-info btn-custom">
        <i class="fa-solid fa-guitar"></i> Upload Instrumentals
      </a>
    </div>

    <div class="mt-4">
      <a href="admin.php" class="btn btn-primary btn-lg">
        <i class="fa-solid fa-house"></i> Back to Dashboard
      </a>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
