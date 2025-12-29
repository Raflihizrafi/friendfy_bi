<?php
include "../config/db.php";

if (isset($_POST['upload'])) {
    $img = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$img);
    $cap = $_POST['caption'];
    $uid = $_SESSION['user']['id'];

    mysqli_query($conn, "INSERT INTO posts VALUES(NULL,'$uid','$img','$cap',NOW())");
    header("Location: ../index.php");
}
?>

<form method="post" enctype="multipart/form-data">
    <input type="file" name="image"><br>
    <textarea name="caption"></textarea><br>
    <button name="upload">Upload</button>
</form>
