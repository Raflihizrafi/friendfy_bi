<?php
include "../config/db.php";

$post_id = intval($_GET['post_id'] ?? 0);
if(!$post_id) exit;

$q = mysqli_query($conn,"
    SELECT 
        c.comment,
        c.created_at,
        u.username,
        u.avatar
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.post_id = '$post_id'
    ORDER BY c.id ASC
");

while($c = mysqli_fetch_assoc($q)){

    $avatar = $c['avatar'] ?: 'default.png';

    echo '
    <div class="comment-item">
        <img src="uploads/avatar/'.$avatar.'" class="comment-avatar">
        <div class="comment-body">
            <div class="comment-user">'.htmlspecialchars($c['username']).'</div>
            <div class="comment-text">'.nl2br(htmlspecialchars($c['comment'])).'</div>
        </div>
    </div>
    ';
}
