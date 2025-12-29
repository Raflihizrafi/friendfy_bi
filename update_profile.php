<?php
include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$id       = $_SESSION['user']['id'];
$username = mysqli_real_escape_string($conn, $_POST['username']);
$bio      = mysqli_real_escape_string($conn, $_POST['bio']);

$avatar_sql = "";

// UPLOAD AVATAR
if (!empty($_FILES['avatar']['name'])) {
    $name = time() . "_" . $_FILES['avatar']['name'];
    move_uploaded_file($_FILES['avatar']['tmp_name'], "uploads/avatar/" . $name);
    $avatar_sql = ", avatar='$name'";
    $_SESSION['user']['avatar'] = $name;
}

// UPDATE DATABASE
mysqli_query($conn,"
    UPDATE users 
    SET username='$username', bio='$bio' $avatar_sql
    WHERE id='$id'
");

// UPDATE SESSION
$_SESSION['user']['username'] = $username;
$_SESSION['user']['bio'] = $bio;

header("Location: profile.php");
exit;
