<?php

include "../config/db.php";

if (!isset($_SESSION['user'])) exit;

$id = intval($_POST['id'] ?? 0);
$user_id = $_SESSION['user']['id'];

if($id){
    mysqli_query($conn,"UPDATE notifications SET is_read=1 WHERE id='$id' AND user_id='$user_id'");
}
