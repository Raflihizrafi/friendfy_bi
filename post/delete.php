<?php
include "../config/db.php";



if (!isset($_SESSION['user'])) {
    echo "Access denied"; 
    exit;
}

$user_id = $_SESSION['user']['id'];
$post_id = intval($_POST['post_id']);

// cek post milik user
$q = mysqli_query($conn, "SELECT * FROM posts WHERE id='$post_id' AND user_id='$user_id'");
if(mysqli_num_rows($q) == 0){
    echo "Post not found or permission denied";
    exit;
}

// hapus media dulu jika ada
$post = mysqli_fetch_assoc($q);
if($post['media']){
    @unlink("../uploads/".$post['media']);
}

// hapus post
mysqli_query($conn, "DELETE FROM posts WHERE id='$post_id'");

// hapus likes & comments terkait
mysqli_query($conn, "DELETE FROM likes WHERE post_id='$post_id'");
mysqli_query($conn, "DELETE FROM comments WHERE post_id='$post_id'");

echo "ok";
