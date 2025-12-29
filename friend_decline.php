<?php
include "config/db.php";

if (!isset($_SESSION['user'])) {
    exit;
}

$request_id = intval($_POST['request_id']);

mysqli_query($conn, "
    DELETE FROM friends 
    WHERE id='$request_id' AND status='pending'
");
