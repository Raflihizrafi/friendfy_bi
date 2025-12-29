<?php

$conn = new mysqli("localhost","root","","db_sosmed");

if(!isset($_SESSION['user_id'])){
    $_SESSION['user_id'] = 1;
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $file = $_FILES['story_file'];
    $name = $file['name'];
    $tmp  = $file['tmp_name'];

    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    $allowed_img = ['jpg','jpeg','png','gif'];
    $allowed_vid = ['mp4','webm','mov','avi'];

    // Tentukan tipe media
    if(in_array($ext,$allowed_img)){
        $media_type = 'image';
    } elseif(in_array($ext,$allowed_vid)){
        $media_type = 'video';
    } else {
        die("File tidak didukung");
    }

    // Folder upload
    $folder = "uploads/story/";
    if(!is_dir($folder)){
        mkdir($folder,0777,true);
    }

    $newname = time()."_".$name;
    $path = $folder.$newname;

    if(move_uploaded_file($tmp,$path)){

        $stmt = $conn->prepare("
            INSERT INTO stories(user_id,image,media_type)
            VALUES (?,?,?)
        ");
        $stmt->bind_param("iss",$user_id,$path,$media_type);
        $stmt->execute();

        header("Location: story_form.php");
        exit;
    } else {
        echo "Gagal upload";
    }
}
?>
