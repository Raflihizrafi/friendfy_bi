<?php
include "config/db.php";

if (!isset($_SESSION['user'])) {
    exit("Unauthorized");
}

if (!isset($_POST['request_id'])) {
    exit("Invalid request");
}

$request_id = intval($_POST['request_id']);

// ambil data request
$q = mysqli_query($conn, "
    SELECT user_id, friend_id 
    FROM friends 
    WHERE id='$request_id' AND status='pending'
");

if (mysqli_num_rows($q) == 0) {
    exit("Request not found");
}

$data = mysqli_fetch_assoc($q);

$user_id   = $data['user_id'];    // penerima
$friend_id = $data['friend_id'];  // pengirim

// update request jadi accepted
mysqli_query($conn, "
    UPDATE friends 
    SET status='accepted' 
    WHERE id='$request_id'
");

// insert balik supaya jadi teman dua arah
mysqli_query($conn, "
    INSERT INTO friends (user_id, friend_id, status)
    VALUES ('$friend_id', '$user_id', 'accepted')
");

echo "OK";
