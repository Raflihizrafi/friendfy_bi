<?php
require_once "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Friends | Friendify</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/global.css">

</head>
<body class="page-friends">

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <h2>👥 Friends</h2>
        <a href="index.php">⬅ Back</a>
    </div>

    <!-- FRIEND LIST -->
    <div class="section-title">Your Friends</div>
    <div class="list">

<?php
$q = mysqli_query($conn, "
    SELECT u.id, u.username, u.avatar
    FROM friends f
    JOIN users u ON u.id = f.friend_id
    WHERE f.user_id='$user_id'
    AND f.status='accepted'
");

if (mysqli_num_rows($q) == 0) {
    echo "<div class='empty'>No friends yet</div>";
}

while ($f = mysqli_fetch_assoc($q)):
?>
        <div class="item">
            <div class="user">
                <img src="uploads/avatar/<?= htmlspecialchars($f['avatar']) ?>" class="friend-avatar">
                <b><?= htmlspecialchars($f['username']) ?></b>
            </div>
            <div class="actions">
                <a class="chat" href="chat.php?id=<?= $f['id'] ?>">💬 Chat</a>
            </div>
        </div>
<?php endwhile; ?>

    </div>

    <!-- FRIEND REQUESTS -->
    <div class="section-title">Friend Requests</div>
    <div class="list">

<?php
$r = mysqli_query($conn, "
    SELECT f.id, u.username, u.avatar
    FROM friends f
    JOIN users u ON u.id = f.user_id
    WHERE f.friend_id='$user_id' AND f.status='pending'
");

if (mysqli_num_rows($r) == 0) {
    echo "<div class='empty'>No requests</div>";
}

while ($req = mysqli_fetch_assoc($r)):
?>
        <div class="item">
            <div class="user">
                <img src="uploads/avatar/<?= htmlspecialchars($req['avatar']) ?>" class="friend-avatar">
                <b><?= htmlspecialchars($req['username']) ?></b>
            </div>
            <div class="actions">
                <button onclick="acceptFriend(<?= $req['id'] ?>)">✅ Accept</button>
                <button onclick="declineFriend(<?= $req['id'] ?>)">❌ Decline</button>
            </div>
        </div>
<?php endwhile; ?>

    </div>

</div>

<script>
function acceptFriend(requestId){
    fetch("friend_accept.php",{
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"request_id="+requestId
    })
    .then(res=>res.text())
    .then(msg=>{
        if(msg==="OK"){
            location.reload();
        }else{
            alert(msg);
        }
    });
}

function declineFriend(requestId){
    fetch("friend_decline.php",{
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"request_id="+requestId
    })
    .then(()=>location.reload());
}
</script>

</body>
</html>
