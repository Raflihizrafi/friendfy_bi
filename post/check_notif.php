<?php
if (session_status() === PHP_SESSION_NONE) {
    
}

include "../config/db.php";

$user_id = $_SESSION['user']['id'];

$q = mysqli_query($conn, "
    SELECT id FROM notifications 
    WHERE user_id='$user_id' AND is_read=0
");

echo mysqli_num_rows($q);
