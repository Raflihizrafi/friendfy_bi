<?php
include "config/db.php";
header('Content-Type: application/json');

$user_id = intval($_GET['user_id'] ?? 0);
if($user_id == 0){
    echo json_encode([]);
    exit;
}

$q = mysqli_query($conn,"
    SELECT id, user_id AS owner_id, image, media_type
    FROM stories
    WHERE user_id = '$user_id'
    ORDER BY id ASC
");

$data = [];

while($r = mysqli_fetch_assoc($q)){
    $data[] = [
        "url" => $r['image'],          // ⬅️ SUDAH FULL PATH
        "media_type" => $r['media_type'],
        "owner_id" => $r['owner_id']
    ];
}

echo json_encode($data);
