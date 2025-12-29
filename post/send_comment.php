<?php
include "../config/db.php";

if (!isset($_SESSION['user'])) exit;

$user_id = $_SESSION['user']['id'];
$post_id = intval($_POST['post_id'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if(!$post_id || $comment === '') exit("invalid");

$comment = mysqli_real_escape_string($conn, $comment);

mysqli_query($conn,"
    INSERT INTO comments (user_id, post_id, comment, created_at)
    VALUES ('$user_id','$post_id','$comment',NOW())
");

$p = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT user_id FROM posts WHERE id='$post_id'
"));

if($p && $p['user_id'] != $user_id){
    mysqli_query($conn,"
        INSERT INTO notifications (user_id, from_user_id, post_id, type)
        VALUES ('{$p['user_id']}','$user_id','$post_id','comment')
    ");
}

echo "ok";
