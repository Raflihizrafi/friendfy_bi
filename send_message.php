<?php
require_once "config/db.php";

$from = $_SESSION['user']['id'];
$to = $_POST['to'];
$msg = $_POST['message'];

mysqli_query($conn, "
    INSERT INTO messages (sender_id, receiver_id, message)
    VALUES ('$from','$to','$msg')
");

header("Location: chat.php?id=$to");
