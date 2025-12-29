<?php
require_once "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id   = $_SESSION['user']['id'];
$friend_id = $_GET['id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chat | Friendify</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/global.css">
</head>

<body class="page-chat">


<div class="chat-card">

    <div class="chat-header">
        <a href="friends.php" class="back-btn">←</a>
        <div class="chat-title">Chat</div>
    </div>

    <div class="chat-body" id="chatBody">
        <?php
        $q = mysqli_query($conn, "
            SELECT * FROM messages
            WHERE (sender_id='$user_id' AND receiver_id='$friend_id')
               OR (sender_id='$friend_id' AND receiver_id='$user_id')
            ORDER BY id ASC
        ");

        while ($m = mysqli_fetch_assoc($q)):
            $isMe = $m['sender_id'] == $user_id;
        ?>
            <div class="message <?= $isMe ? 'me' : 'friend' ?>">
                <?= htmlspecialchars($m['message']) ?>
            </div>
        <?php endwhile; ?>
    </div>

    <form class="chat-input" method="POST" action="send_message.php">
        <input type="hidden" name="to" value="<?= $friend_id ?>">
        <input type="text" name="message" placeholder="Type a message..." required>
        <button type="submit">Send</button>
    </form>

</div>

<script>
    const chatBody = document.getElementById("chatBody");
    chatBody.scrollTop = chatBody.scrollHeight;
</script>

</body>
</html>
