<?php
include "../config/db.php";
$q = $_GET['q'];

$r = mysqli_query($conn, "
    SELECT id, username FROM users
    WHERE username LIKE '%$q%'
    LIMIT 10
");

while ($u = mysqli_fetch_assoc($r)):
?>
<a href="profile.php?id=<?= $u['id'] ?>">
    👤 <?= $u['username'] ?>
</a>
<?php endwhile; ?>
