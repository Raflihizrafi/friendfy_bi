<?php
include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$user = $_SESSION['user'];
$avatar = $user['avatar'] ?: "default.png";
$bio    = $user['bio'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile • Friendify</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:Poppins;
    background:#f3f4f6;
}
.profile-wrapper{
    max-width:420px;
    margin:50px auto;
    background:#fff;
    padding:24px;
    border-radius:16px;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
}
.profile-wrapper h2{
    text-align:center;
    margin-bottom:20px;
}
.avatar-box{
    position:relative;
    width:130px;
    height:130px;
    margin:0 auto 20px;
}
.profile-avatar{
    width:130px;
    height:130px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid #6366f1;
}
.avatar-upload{
    position:absolute;
    bottom:0;
    right:0;
    width:36px;
    height:36px;
    border-radius:50%;
    background:#6366f1;
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    cursor:pointer;
}
input, textarea{
    width:100%;
    padding:12px;
    border-radius:12px;
    border:1px solid #ddd;
    margin-bottom:12px;
    font-family:Poppins;
}
textarea{
    resize:none;
    min-height:90px;
}
input:focus, textarea:focus{
    outline:none;
    border-color:#6366f1;
}
button{
    width:100%;
    padding:12px;
    background:#6366f1;
    color:#fff;
    border:none;
    border-radius:12px;
    cursor:pointer;
}
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#6366f1;
}
</style>
</head>
<body>

<div class="profile-wrapper">

<h2>Edit Profile</h2>

<form action="update_profile.php" method="POST" enctype="multipart/form-data">

    <div class="avatar-box">
        <img src="uploads/avatar/<?= htmlspecialchars($avatar) ?>" class="profile-avatar" id="preview">
        <label class="avatar-upload">
            ✎
            <input type="file" name="avatar" hidden accept="image/*"
                   onchange="previewAvatar(event)">
        </label>
    </div>

    <!-- NAMA BISA DIEDIT -->
    <input type="text"
           name="username"
           value="<?= htmlspecialchars($user['username']) ?>"
           required>

    <!-- BIO -->
    <textarea name="bio"
              placeholder="Tell something about yourself..."><?= htmlspecialchars($bio) ?></textarea>

    <button type="submit">💾 Save Changes</button>
</form>

<a href="profile.php" class="back">⬅ Back to Profile</a>

</div>

<script>
function previewAvatar(e){
    document.getElementById("preview").src =
        URL.createObjectURL(e.target.files[0]);
}
</script>

</body>
</html>
