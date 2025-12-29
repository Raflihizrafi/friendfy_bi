<?php
include "../config/db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];
$content = trim($_POST['content'] ?? '');
$media = null;
$type  = null;

if(!empty($_FILES['media']['name'])){
    $allowed = ['jpg','jpeg','png','gif','mp4','mov','avi','mkv','webm'];
    $ext = strtolower(pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION));

    if(!in_array($ext, $allowed)){
        die("File tidak didukung");
    }

    $media = time().'_'.rand(1000,9999).'.'.$ext;
    move_uploaded_file($_FILES['media']['tmp_name'], "../uploads/".$media);

    $mime = mime_content_type("../uploads/".$media);
    $type = str_starts_with($mime, 'video') ? 'video' : 'image';
}

$stmt = $conn->prepare("
    INSERT INTO posts (user_id, content, media, type, created_at)
    VALUES (?, ?, ?, ?, NOW())
");
$stmt->bind_param("isss", $user_id, $content, $media, $type);

if($stmt->execute()){
    header("Location: ../index.php");
    exit;
} else {
    die("Gagal menyimpan postingan");
}
