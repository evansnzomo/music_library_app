<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifications - Chat View</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #e5ddd5;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .chat-container {
      max-width: 600px;
      margin: 50px auto;
      background: #ffffff;
      border-radius: 15px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .chat-header {
      background-color: #075E54;
      color: white;
      padding: 15px;
      text-align: center;
      font-weight: bold;
      letter-spacing: 1px;
    }
    .chat-body {
      padding: 20px;
      max-height: 70vh;
      overflow-y: auto;
      background-color: #dcf8c6;
    }
    .message {
      display: flex;
      flex-direction: column;
      max-width: 75%;
      margin-bottom: 15px;
      padding: 10px 15px;
      border-radius: 15px;
      position: relative;
      animation: fadeIn 0.4s ease-in-out;
    }
    .message.sent {
      align-self: flex-end;
      background-color: #DCF8C6;
      border-bottom-right-radius: 0;
    }
    .message.received {
      align-self: flex-start;
      background-color: #ffffff;
      border-bottom-left-radius: 0;
    }
    .sender {
      font-weight: bold;
      color: #075E54;
      font-size: 0.9rem;
    }
    .text {
      font-size: 1rem;
      color: #333;
      margin-top: 2px;
      word-wrap: break-word;
    }
    .time {
      font-size: 0.8rem;
      color: gray;
      align-self: flex-end;
      margin-top: 3px;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

<div class="chat-container">
  <div class="chat-header">
    Notifications
  </div>
  <div class="chat-body">
    <?php
    $sql = "SELECT `from`, message, timestamp FROM notifications ORDER BY timestamp ASC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0):
      $count = 0;
      while ($row = $result->fetch_assoc()):
        $isSent = ($count % 2 == 0) ? 'sent' : 'received'; // alternate styling
        ?>
        <div class="message <?php echo $isSent; ?>">
          <div class="sender"><?php echo htmlspecialchars($row['from']); ?></div>
          <div class="text"><?php echo htmlspecialchars($row['message']); ?></div>
          <div class="time"><?php echo date("M d, H:i", strtotime($row['timestamp'])); ?></div>
        </div>
      <?php
      $count++;
      endwhile;
    else:
      echo '<div class="text-center text-muted mt-3">No notifications found.</div>';
    endif;

    $conn->close();
    ?>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
