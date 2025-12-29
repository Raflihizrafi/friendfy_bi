<?php
include "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_GET['id'];
$post = $_GET['post'];

// UPDATE NOTIF
mysqli_query($conn, "
    UPDATE notifications 
    SET is_read=1 
    WHERE id='$id' 
    AND user_id='{$_SESSION['user']['id']}'
");

// BALIK KE POST
header("Location: ../index.php#post-$post");
exit;
