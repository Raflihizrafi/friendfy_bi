<?php
include "config/db.php";


if(!isset($_SESSION['user'])){
    exit("Unauthorized");
}

$url = $_POST['url'] ?? '';
if(!$url) exit("No file");

$real = realpath($url);
$base = realpath("uploads/story");

if(!$real || strpos($real, $base) !== 0){
    exit("Invalid path");
}

// CEK PEMILIK
$q = mysqli_query($conn,"SELECT user_id FROM stories WHERE image='$url'");
$r = mysqli_fetch_assoc($q);

if(!$r || $r['user_id'] != $_SESSION['user']['id']){
    exit("Forbidden");
}

// HAPUS FILE (SUPPRESS WARNING)
if(file_exists($real)){
    @unlink($real);
}

// HAPUS DB
mysqli_query($conn,"DELETE FROM stories WHERE image='$url'");

echo "ok";
