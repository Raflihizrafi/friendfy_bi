<?php
include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create Post • Friendify</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/global.css">
</head>
<body class="page-create">

<div class="create-wrapper">

  <!-- Tombol Back -->
  <button type="button" class="back-btn" onclick="location.href='index.php'">
    ⬅️ Back to Home
  </button>

  <form class="create-post" action="post/store.php" method="post" enctype="multipart/form-data">
    <h3>Create New Post</h3>

    <textarea name="content" placeholder="What's on your mind?" required></textarea>

    <!-- MEDIA BOX -->
    <label class="media-box">
      <input type="file" name="media" accept="image/*,video/*" onchange="previewMedia(event)">
      <div class="media-placeholder">➕ <span>Add Photo / Video</span></div>
      <img id="previewImg" style="display:none;">
      <video id="previewVideo" controls style="display:none;"></video>
    </label>

    <div class="actions">
      <button type="submit" class="post-btn">Post</button>
    </div>
  </form>

</div>


<script>
function previewMedia(e){
  const file = e.target.files[0];
  if(!file) return;

  const img = document.getElementById("previewImg");
  const vid = document.getElementById("previewVideo");

  img.style.display = "none";
  vid.style.display = "none";

  if(file.type.startsWith("image")){
    img.src = URL.createObjectURL(file);
    img.style.display = "block";
  } else if(file.type.startsWith("video")){
    vid.src = URL.createObjectURL(file);
    vid.style.display = "block";
  }
}
</script>

</body>
</html>
