<?php
include "config/db.php";

$me = $_SESSION['user']['id'];
$q  = mysqli_real_escape_string($conn, $_GET['q']);

$sql = mysqli_query($conn,"
    SELECT id, username, avatar
    FROM users
    WHERE username LIKE '%$q%'
    AND id != '$me'
    LIMIT 10
");

if(mysqli_num_rows($sql) == 0){
    echo "<div class='search-empty'>User tidak ditemukan</div>";
    exit;
}

while($u = mysqli_fetch_assoc($sql)):
?>
<a href="user.php?id=<?= $u['id'] ?>" class="search-item">
    <img src="uploads/avatar/<?= $u['avatar'] ?: 'default.png' ?>" class="search-avatar">
    <div class="search-info">
        <span class="search-username"><?= htmlspecialchars($u['username']) ?></span>
        <span class="search-subtext">Lihat profil</span>
    </div>
</a>
<?php endwhile; ?>
