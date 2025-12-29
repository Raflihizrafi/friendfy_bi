<?php
include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$user   = $_SESSION['user'];
$avatar = $user['avatar'] ?: "default.png";
$bio    = $user['bio'] ?? "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($user['username']) ?> • Profile</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/global.css">

</head>
<body class="page-profile">


<div class="profile-card">
    <img src="uploads/avatar/<?= htmlspecialchars($avatar) ?>">
    <h2><?= htmlspecialchars($user['username']) ?></h2>
    <p><?= nl2br(htmlspecialchars($bio)) ?: "No bio yet." ?></p>

    <div class="profile-actions">
        <a href="edit_profile.php" class="edit-btn">✏ Edit Profile</a>
        <a href="index.php" class="home-btn">🏠 Back Home</a>
    </div>
</div>

</body>
</html>
