<?php

include "config/db.php";

if (!isset($_SESSION['user'])) {
    exit("Unauthorized");
}

$me = $_SESSION['user']['id'];
$friend_id = $_POST['friend_id'] ?? null;

if (!$friend_id || $friend_id == $me) {
    exit("Invalid request");
}

// cek sudah ada hubungan
$check = mysqli_query($conn, "
    SELECT id FROM friends
    WHERE 
    (user_id='$me' AND friend_id='$friend_id')
    OR
    (user_id='$friend_id' AND friend_id='$me')
");

if (mysqli_num_rows($check) > 0) {
    exit("Already requested or friends");
}

// kirim request
mysqli_query($conn, "
    INSERT INTO friends (user_id, friend_id, status)
    VALUES ('$me', '$friend_id', 'pending')
");

echo "Friend request sent";
