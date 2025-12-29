<?php

include "config/db.php";

if(!isset($_SESSION['user'])){
    exit("Not login");
}

$user_id = $_SESSION['user']['id'];

$file = $_FILES['story'];

$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

$allowed_img = ['jpg','jpeg','png','gif'];
$allowed_vid = ['mp4','webm','mov','avi'];

if(in_array($ext,$allowed_img)){
    $media_type = 'image';
}
elseif(in_array($ext,$allowed_vid)){
    $media_type = 'video';
}
else{
    exit("File tidak didukung");
}

$folder = "uploads/story/";

if(!is_dir($folder)){
    mkdir($folder,0777,true);
}

$newname = time()."_".$file['name'];
$path = $folder.$newname;

if(move_uploaded_file($file['tmp_name'],$path)){

    mysqli_query($conn,"
        INSERT INTO stories(user_id,image,media_type,created_at)
        VALUES('$user_id','$path','$media_type',NOW())
    ");

    echo "ok";
}else{
    echo "gagal";
}
