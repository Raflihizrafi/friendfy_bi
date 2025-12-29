<?php


if(!isset($_SESSION['user_id'])){
    $_SESSION['user_id'] = 1;
}

$conn = new mysqli("localhost","root","","db_sosmed");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Upload Story</title>

<link rel="stylesheet" href="assets/css/global.css">
</head>
<body class="page-story">


<h2>Upload Story</h2>

<form action="upload_story.php" method="post" enctype="multipart/form-data">
    <input type="file" name="story_file" required>
    <button type="submit">Upload</button>
</form>

<hr>

<h3>Story</h3>

<div class="story-wrapper">

<?php
$q = $conn->query("SELECT * FROM stories ORDER BY id DESC");

if($q->num_rows > 0){
    while($s = $q->fetch_assoc()){
?>
<div class="story-item">

<?php if($s['media_type']=='image'){ ?>

    <img src="<?= $s['image'] ?>">

<?php } else { ?>

    <video src="<?= $s['image'] ?>" autoplay muted loop></video>

<?php } ?>

</div>
<?php
    }
} else {
    echo "Belum ada story.";
}
?>

</div>

</body>
</html>
