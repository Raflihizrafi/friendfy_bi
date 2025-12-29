<?php
if (session_status() === PHP_SESSION_NONE) {
    
}

include "../config/db.php";

$user_id = $_SESSION['user']['id'];

$q = mysqli_query($conn, "
    SELECT 
        n.id,
        n.post_id,
        n.type,
        n.created_at,
        u.username
    FROM notifications n
    JOIN users u ON u.id = n.from_user
    WHERE n.user_id = '$user_id'
    ORDER BY n.id DESC
    LIMIT 10
");

if (mysqli_num_rows($q) == 0) {
    echo "<div class='notif-empty'>No notifications</div>";
    exit;
}

while ($n = mysqli_fetch_assoc($q)):
?>
<div class="notif-item"
     onclick="openPostFromNotif(<?= $n['post_id'] ?>, <?= $n['id'] ?>)">
    <?php if ($n['type'] == 'comment'): ?>
        💬 <b><?= htmlspecialchars($n['username']) ?></b> commented your post
    <?php elseif ($n['type'] == 'like'): ?>
        ❤️ <b><?= htmlspecialchars($n['username']) ?></b> liked your post
    <?php else: ?>
        🔔 <b><?= htmlspecialchars($n['username']) ?></b> activity
    <?php endif; ?>
    <br>
    <small><?= $n['created_at'] ?></small>
</div>
<?php endwhile; ?>
