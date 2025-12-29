<?php

include "config/db.php";

$me = $_SESSION['user']['id'];
$action = $_POST['action'];

if($action == "add"){
    $id = $_POST['id'];
    mysqli_query($conn,"
        INSERT INTO friends (user_id, friend_id, status)
        VALUES ('$me','$id','pending')
    ");
}

if($action == "accept"){
    $id = $_POST['id'];
    mysqli_query($conn,"
        UPDATE friends SET status='accepted'
        WHERE id='$id'
    ");
}

if($action == "reject"){
    $id = $_POST['id'];
    mysqli_query($conn,"
        DELETE FROM friends WHERE id='$id'
    ");
}
