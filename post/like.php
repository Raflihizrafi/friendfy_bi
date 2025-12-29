<?php

include "../config/db.php";

header("Content-Type: application/json");

if (!isset($_SESSION['user'])) {
    echo json_encode(["error"=>true,"msg"=>"Not logged in"]);
    exit;
}

$user_id = $_SESSION['user']['id'];
$post_id = intval($_GET['id'] ?? 0);
if (!$post_id) {
    echo json_encode(["error"=>true,"msg"=>"Invalid post"]);
    exit;
}

// cek apakah sudah like
$check = mysqli_query($conn,"SELECT id FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");
if (mysqli_num_rows($check)) {
    // hapus like
    mysqli_query($conn,"DELETE FROM likes WHERE user_id='$user_id' AND post_id='$post_id'");
} else {
    // insert like
    mysqli_query($conn,"INSERT INTO likes(user_id, post_id) VALUES('$user_id','$post_id')");

    // insert notif
    $post = mysqli_fetch_assoc(mysqli_query($conn,"SELECT user_id FROM posts WHERE id='$post_id'"));
    if ($post && $post['user_id'] != $user_id) {
        mysqli_query($conn,"INSERT INTO notifications(user_id, from_user_id, post_id, type, created_at)
            VALUES ('{$post['user_id']}','$user_id','$post_id','like',NOW())");
    }
}

// total like
$count = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM likes WHERE post_id='$post_id'"));

echo json_encode(["error"=>false,"likes"=>$count]);
