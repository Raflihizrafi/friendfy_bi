<?php

include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$me = $_SESSION['user']['id'];
$profile_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// ambil data user yg dikunjungi
$userQ = mysqli_query($conn,"
    SELECT id, username, avatar
    FROM users
    WHERE id='$profile_id'
");
$user = mysqli_fetch_assoc($userQ);

if(!$user){
    echo "User tidak ditemukan";
    exit;
}

// cek status pertemanan
$friendQ = mysqli_query($conn,"
    SELECT * FROM friends
    WHERE 
    (user_id='$me' AND friend_id='$profile_id')
    OR
    (user_id='$profile_id' AND friend_id='$me')
");
$friend = mysqli_fetch_assoc($friendQ);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($user['username']) ?> | Friendify</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/global.css">

</head>

<body class="page-user-profile">


<div class="profile-wrap">
    <img src="uploads/avatar/<?= $user['avatar'] ?: 'default.png' ?>">
    <h2><?= htmlspecialchars($user['username']) ?></h2>

    <div class="profile-actions">
        <?php if(!$friend): ?>
            <button class="add" onclick="sendRequest(<?= $profile_id ?>)">➕ Add Friend</button>

        <?php elseif($friend['status']=='pending' && $friend['user_id']==$me): ?>
            <button class="pending" disabled>⏳ Pending</button>

        <?php elseif($friend['status']=='pending' && $friend['friend_id']==$me): ?>
            <button class="accept" onclick="acceptFriend(<?= $friend['id'] ?>)">✅ Accept</button>
            <button class="reject" onclick="rejectFriend(<?= $friend['id'] ?>)">❌ Reject</button>

        <?php else: ?>
            <button class="friend" disabled>✔ Friends</button>
        <?php endif; ?>
    </div>

    <a href="index.php" class="back">← Back to Home</a>
</div>

<script>
function sendRequest(id){
    fetch("friend_action.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"action=add&id="+id
    }).then(()=>location.reload());
}

function acceptFriend(id){
    fetch("friend_action.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"action=accept&id="+id
    }).then(()=>location.reload());
}

function rejectFriend(id){
    fetch("friend_action.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"action=reject&id="+id
    }).then(()=>location.reload());
}
</script>

</body>
</html>
