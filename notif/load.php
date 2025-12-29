<?php
include "../config/db.php";

$q = mysqli_query($conn, "
    SELECT * FROM notifications
    WHERE user_id='{$_SESSION['user']['id']}'
    ORDER BY id DESC
");

while ($n = mysqli_fetch_assoc($q)):
?>
<a href="index.php?post=<?= $n['post_id'] ?>&comment=<?= $n['comment_id'] ?>">
    💬 New comment
</a>
<?php endwhile; ?>
