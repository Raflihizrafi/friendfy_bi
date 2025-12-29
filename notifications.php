<?php

include "config/db.php";

if (!isset($_SESSION['user'])) { header("Location: auth/login.php"); exit; }

$user_id = $_SESSION['user']['id'];

$notif = mysqli_query($conn,"
    SELECT n.*, u.username, u.avatar
    FROM notifications n
    JOIN users u ON n.from_user_id = u.id
    WHERE n.user_id='$user_id'
    ORDER BY n.id DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications • Friendify</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/global.css">
</head>
<body class="page-notifications">

<div class="app">
    <aside class="sidebar">
        <div class="logo">Friendify</div>
        <ul class="menu">
            <li onclick="location.href='index.php'">🏠 Home</li>
            <li class="active">🔔 Notifications</li>
            <li><a href="auth/logout.php" style="color:red;">🚪 Logout</a></li>
        </ul>
    </aside>

    <div class="content">
        <div class="header">🔔 Notifications</div>
        <main class="feed">

        <?php if(mysqli_num_rows($notif)==0): ?>
            <div class="empty">No notifications</div>
        <?php endif; ?>

        <?php while($n=mysqli_fetch_assoc($notif)): ?>
            <div class="notif-card <?= $n['is_read'] ? '' : 'unread' ?>"
                 onclick="openNotif(<?= $n['id'] ?>,<?= $n['post_id'] ?>)">
                <img src="uploads/avatar/<?= $n['avatar'] ?: 'default.png' ?>" class="notif-avatar">
                <div class="notif-content">
                    <b><?= htmlspecialchars($n['username']) ?></b>
                    <?= $n['type']=='comment' ? 'commented on your post' : 'liked your post' ?>
                    <div class="notif-time"><?= $n['created_at'] ?></div>
                </div>
            </div>
        <?php endwhile; ?>

        </main>
    </div>
</div>

<script>
function openNotif(id, post){
    fetch("post/read_notif.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"id="+id
    }).then(()=>{ location.href="index.php#post-"+post; });
}
</script>

</body>
</html>
