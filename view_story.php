<?php
require "config.php";
$user_id = $_GET['user_id'];

$q = mysqli_query($conn,"
SELECT * FROM stories 
WHERE user_id=$user_id 
AND created_at >= NOW() - INTERVAL 24 HOUR
ORDER BY created_at ASC
");
?>

<div class="viewer">
<?php while($s = mysqli_fetch_assoc($q)): ?>

    <?php if($s['type']=="video"): ?>
        <video src="uploads/stories/<?= $s['file'] ?>" controls autoplay></video>
    <?php else: ?>
        <img src="uploads/stories/<?= $s['file'] ?>">
    <?php endif; ?>

<?php endwhile; ?>
</div>
