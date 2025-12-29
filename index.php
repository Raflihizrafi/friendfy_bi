<?php

include "config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: auth/login.php");
    exit;
}

$user_id = $_SESSION['user']['id'];

$notif_count = mysqli_num_rows(mysqli_query($conn,"
    SELECT id FROM notifications 
    WHERE user_id='$user_id' AND is_read=0
"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">

<title>Friendify</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/global.css">
</head>
<body class="page-home">


<div class="app">

<!-- ================= SIDEBAR ================= -->
<aside class="sidebar">
    <h1 class="logo">
    <img src="assets/css/img/logo1.png" alt="Logo" style="height:150px; vertical-align:middle; margin-right:8px;">
    
    </h1>


    <ul class="menu">
        <li class="active" onclick="location.href='index.php'">🏠 Home</li>

        <li class="search-box">
            🔍 <input type="text" id="searchInput" placeholder="Search user..." autocomplete="off">
        </li>

        <li onclick="location.href='friends.php'">👥 Friends</li>

        <li onclick="location.href='notifications.php'">
           🔔 Notification <span id="notif-count">(<?= $notif_count ?>)</span>
        </li>

        <li onclick="location.href='create.php'">➕ Create</li>

        <li onclick="location.href='profile.php'">
            <?php $avatar = $_SESSION['user']['avatar'] ?: "default.png"; ?>
            <img src="uploads/avatar/<?= htmlspecialchars($avatar) ?>" class="mini-avatar">
            <?= htmlspecialchars($_SESSION['user']['username']) ?>
        </li>

        <li>
            <a href="auth/logout.php" style="color:red;text-decoration:none;">🚪 Logout</a>
        </li>
    </ul>
</aside>

<div id="searchResult" class="search-result"></div>

<?php
$stories = mysqli_query($conn,"
    SELECT 
        u.id as user_id,
        u.username,
        u.avatar,
        MIN(s.id) AS first_story_id
    FROM users u
    JOIN stories s ON s.user_id = u.id
    WHERE s.created_at >= NOW() - INTERVAL 1 DAY
    GROUP BY u.id
    ORDER BY MAX(s.id) DESC
");
?>

<!-- ================= FEED ================= -->
<main class="feed">



<!-- ================= STORY BAR ================= -->
<div class="stories">

    <!-- ADD STORY -->
   <!-- Story Add -->
<div class="story-item add-story" onclick="document.getElementById('storyUpload').click()">
    <img src="uploads/avatar/<?= htmlspecialchars($avatar) ?>" alt="Your Story">
    <div class="add-icon">+</div>
    <span>Your Story</span>
</div>

<input type="file" id="storyUpload" style="display:none" accept="image/*,video/*" onchange="uploadStory(this)">



    <?php while($u = mysqli_fetch_assoc($stories)): ?>
    <div class="story-item" onclick="openUserStory(<?= $u['user_id'] ?>)">
        <img src="uploads/avatar/<?= $u['avatar'] ?: 'default.png' ?>">
        <span><?= htmlspecialchars($u['username']) ?></span>
    </div>
<?php endwhile; ?>


</div>






<input type="file" id="storyUpload" style="display:none"
       accept="image/*,video/*" onchange="uploadStory(this)">

<?php
$q = mysqli_query($conn,"
    SELECT posts.*, users.username, users.avatar
    FROM posts
    JOIN users ON posts.user_id = users.id
    ORDER BY posts.id DESC
");

?>

<!-- ================= POST ================= -->
<?php while($p = mysqli_fetch_assoc($q)):
    $post_id = $p['id'];

    $avatar = $p['avatar'] ?: 'default.png';
    $content = $p['content'];
    $media = $p['media']; 

    $ext = $media ? strtolower(pathinfo($media, PATHINFO_EXTENSION)) : '';
    $isVideo = in_array($ext, ['mp4','webm','ogg']);

    $like_count = mysqli_num_rows(mysqli_query($conn,"
        SELECT id FROM likes WHERE post_id='$post_id'
    "));
?>

<div class="post" 
     id="post-<?= $post_id ?>"
     data-media="<?= $media ?>"
     data-type="<?= $isVideo ? 'video' : 'image' ?>">


    <!-- HEADER -->
    <div class="post-header">
        <img src="uploads/avatar/<?= $avatar ?>">
        <div>
            <div class="post-user"><?= htmlspecialchars($p['username']) ?></div>
            <div class="post-time"><?= date("H:i", strtotime($p['created_at'])) ?></div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="post-content">
        <?= nl2br(htmlspecialchars($content)) ?>
    </div>

    <!-- MEDIA -->
    <?php if($media): ?>
<div class="post-media">
    <?php if($isVideo): ?>
        <video controls src="uploads/<?= htmlspecialchars($media) ?>"></video>
    <?php else: ?>
        <img src="uploads/<?= htmlspecialchars($media) ?>">
    <?php endif; ?>
</div>
<?php endif; ?>


    <!-- ACTION -->
   <div class="post-actions">
  <button class="action-btn like-btn" onclick="likePost(event,<?= $post_id ?>)">
    <span class="icon">❤️</span>
    <span class="count" id="like-count-<?= $post_id ?>"><?= $like_count ?> likes</span>
  </button>

  <button class="action-btn comment-btn" onclick="openComment(<?= $post_id ?>)">
    <span class="icon">💬</span>
    <span>Comment</span>
  </button>

  <?php if($p['user_id'] == $user_id): ?>
  <button class="action-btn delete-btn" onclick="deletePost(<?= $post_id ?>)">
    <span class="icon">🗑️</span> Delete
  </button>
  <?php endif; ?>
</div>



    



</div>

<?php endwhile; ?>

</main>

<!-- ================= RIGHT BAR ================= -->
 <!-- ================= RIGHT BAR ================= -->
<?php
$suggest = mysqli_query($conn,"
    SELECT id, username, avatar FROM users
    WHERE id != '$user_id'
    AND id NOT IN (
        SELECT friend_id FROM friends WHERE user_id='$user_id'
        UNION
        SELECT user_id FROM friends WHERE friend_id='$user_id'
    )
    LIMIT 5
");
?>

<aside class="rightbar">
    <div class="suggest-card">
        <div class="suggest-title">Friend Suggestions</div>

        <?php if(mysqli_num_rows($suggest) > 0): ?>
            <?php while($s = mysqli_fetch_assoc($suggest)): ?>
                <div class="suggest-item" id="suggest-<?= $s['id'] ?>">
                    <div class="suggest-user">
                        <img src="uploads/avatar/<?= $s['avatar'] ?: 'default.png' ?>">
                        <span><?= htmlspecialchars($s['username']) ?></span>
                    </div>
                    <button class="add-btn" onclick="addFriend(<?= $s['id'] ?>)">
                        Add
                    </button>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="suggest-empty">No suggestions</div>
        <?php endif; ?>

        <!-- FOOTER MASUK BOX PUTIH -->
        <div class="rightbar-footer">
            © 2025 Friendify
        </div>
    </div>
</aside>



<!-- =============== STORY VIEWER ============== -->
<div class="story-viewer" id="storyViewer">
  <span class="close-story" onclick="closeStory()">✖</span>

  <img id="storyImg" style="max-width:90%;max-height:90%;border-radius:10px;display:none">
  <video id="storyVideo" style="max-width:90%;max-height:90%;border-radius:10px;display:none"
controls muted playsinline></video>

</div>

<!-- ================= JAVASCRIPT ================= -->
<script>
// ===== COMMENT =====
let currentPostId = 0;

function openComment(postId){
  currentPostId = postId;

  document.body.style.overflow = "hidden";
  const modal = document.getElementById("commentModal");
  modal.classList.add("active");

  // ===== MASUKKAN POST KE MODAL =====
  const post = document.getElementById("post-"+postId);
  const media = post.dataset.media;
  const type  = post.dataset.type;

  const left = modal.querySelector(".comment-left");
  left.innerHTML = "";

  if(media){
    if(type === "video"){
      left.innerHTML = `
        <video src="uploads/${media}" controls autoplay muted></video>
      `;
    }else{
      left.innerHTML = `
        <img src="uploads/${media}">
      `;
    }
  }else{
    left.innerHTML = `<span style="color:#fff">No media</span>`;
  }

  loadModalComments();
}


function closeComment(){
  document.body.style.overflow = ""; // ⬅️ BALIK NORMAL
  document.getElementById("commentModal")
    .classList.remove("active");
}










function loadModalComments(){
    fetch("post/load_comments.php?post_id=" + currentPostId)
        .then(res => res.text())
        .then(html => {
            document.getElementById("modal-comment-list").innerHTML = html;
        });
}

function sendModalComment(){
    let input = document.getElementById("modal-comment-input");
    if(!input.value.trim()) return;

    let data = new FormData();
    data.append("post_id", currentPostId);
    data.append("comment", input.value);

    fetch("post/send_comment.php", {
        method: "POST",
        body: data
    })
    .then(res => res.text())
    .then(res => {
        if(res.trim() === "ok"){
            input.value = "";
            loadModalComments();
        } else {
            alert(res);
        }
    });
}

function likePost(e,id){
    e.preventDefault();
    e.stopPropagation();

    fetch("post/like.php?id="+id)
        .then(res=>res.json())
        .then(data=>{
            document.getElementById("like-count-"+id).innerText =
                data.likes+" likes";
        });
} 

const commentInput = document.getElementById("modal-comment-input");

commentInput.addEventListener("keydown", function(e){
  if(e.key === "Enter" && !e.shiftKey){
    e.preventDefault();
    sendModalComment();
  }
});


// ===== STORY UPLOAD =====
function uploadStory(input){
    let data=new FormData();
    data.append("story",input.files[0]);

    fetch("story_upload.php",{method:"POST",body:data})
    .then(r=>r.text())
    .then(res=>{
        if(res.trim()=="ok"){ location.reload(); }
        else alert(res);
    });
}

// ===== STORY VIEW SYSTEM =====
let storyIndex = 0;
let storyList = [];

// ================= STORY SYSTEM =================
function openUserStory(user_id){

fetch("get_user_stories.php?user_id=" + user_id)
.then(r => r.json())
.then(list => {

    if(list.length == 0){
        alert("Belum ada story");
        return;
    }

    let i = 0;

    const modal = document.createElement("div");
    modal.className = "story-modal";
    modal.style.cssText = `
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.9);
        display:flex;
        justify-content:center;
        align-items:center;
        z-index:9999;
    `;

    // ==== BUTTON CLOSE ====
    const close = document.createElement("span");
    close.innerHTML = "✖";
    close.style.cssText = `
        position:absolute;
        top:20px;
        right:25px;
        font-size:28px;
        cursor:pointer;
        color:white;
    `;
    close.onclick = ()=> modal.remove();
    modal.appendChild(close);

    // ==== BUTTON PREV ====
    const prev = document.createElement("button");
    prev.innerHTML = "⟨";
    prev.style.cssText = `
        position:absolute;
        left:20px;
        font-size:40px;
        background:none;
        border:none;
        color:white;
        cursor:pointer;
    `;
    prev.onclick = ()=>{ if(i>0){ i--; show(); } };
    modal.appendChild(prev);

    // ==== BUTTON NEXT ====
    const nextBtn = document.createElement("button");
    nextBtn.innerHTML = "⟩";
    nextBtn.style.cssText = `
        position:absolute;
        right:20px;
        font-size:40px;
        background:none;
        border:none;
        color:white;
        cursor:pointer;
    `;
    nextBtn.onclick = ()=>{ if(i<list.length-1){ i++; show(); } };
    modal.appendChild(nextBtn);

    // ==== BUTTON DELETE ====
    // ==== BUTTON DELETE (HANYA PEMILIK) ====
const del = document.createElement("button");
del.innerHTML = "Hapus";
del.style.cssText = `
    position:absolute;
    bottom:30px;
    background:red;
    color:white;
    padding:8px 14px;
    border-radius:8px;
    cursor:pointer;
`;
del.onclick = ()=> deleteStory(list[i].url);

// TAMPILKAN JIKA PEMILIK STORY
if(list[i].owner_id == MY_ID){
    modal.appendChild(del);
}


    const media = document.createElement("div");
    media.style.textAlign = "center";
    modal.appendChild(media);

    document.body.appendChild(modal);

    show();

    function show(){
        media.innerHTML = "";
        let item = list[i];

        if(item.media_type === "video"){
            let v = document.createElement("video");
            v.src = item.url;
            v.controls = true;
            v.autoplay = true;
            v.muted = true;
            v.playsInline = true;
            v.style.maxWidth = "90%";
            v.style.maxHeight = "90%";
            v.style.borderRadius = "12px";

            media.appendChild(v);
        }else{
            let img = document.createElement("img");
            img.src = item.url;
            img.style.maxWidth = "90%";
            img.style.maxHeight = "90%";
            img.style.borderRadius = "12px";
            media.appendChild(img);
        }
    }

});
}




// ===== DELETE POST =====
function deletePost(id){
    if(!confirm("Hapus postingan ini?")) return;
    fetch("post/delete.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"post_id="+id
    }).then(r=>r.text()).then(res=>{
        if(res.trim()=="ok") document.getElementById("post-"+id).remove();
        else alert(res);
    });
}

// ===== FRIEND =====
function addFriend(id){
    fetch("friend_add.php",{
        method:"POST",
        headers:{
            "Content-Type":"application/x-www-form-urlencoded"
        },
        body:"friend_id="+id
    })
    .then(r => r.text())
    .then(res => {
        console.log(res); // debugging

        if(res.trim() === "OK" || res.toLowerCase().includes("sent")){
            const item = document.getElementById("suggest-"+id);
            if(item){
                const btn = item.querySelector(".add-btn");

                if(btn){
                    btn.innerText = "Requested";
                    btn.disabled = true;
                    btn.style.background = "#9ca3af";
                }

                // animasi hilang
                item.style.opacity = "0";
                setTimeout(() => item.remove(), 400);
            }
        } else {
            alert(res);
        }
    })
    .catch(err => {
        alert("Gagal kirim request");
        console.error(err);
    });
}


// ===== DELETESTORY =====
function deleteStory(url){

    if(!confirm("Hapus story ini?")) return;

    fetch("delete_story.php", {
        method: "POST",
        headers: {"Content-Type":"application/x-www-form-urlencoded"},
        body: "url="+encodeURIComponent(url)
    })
    .then(r => r.text())
    .then(t => {
        if(t.trim() === "ok"){
            alert("Story dihapus");
            location.reload();
        } else {
            alert("Gagal: " + t);
        }
    });
}




</script>

<!-- // ===== SEARCH ===== -->

<script>
const searchInput = document.getElementById("searchInput");
const searchResult = document.getElementById("searchResult");

searchInput.addEventListener("keyup", function () {
    let keyword = this.value.trim();

    if (keyword.length === 0) {
        searchResult.innerHTML = "";
        searchResult.style.display = "none";
        return;
    }

    fetch("search_user.php?q=" + encodeURIComponent(keyword))
        .then(res => res.text())
        .then(data => {
            searchResult.innerHTML = data;
            searchResult.style.display = "block";
        });
});
</script>
<script>
const MY_ID = <?= $_SESSION['user']['id'] ?>;
</script>

 </div>
<div class="comment-modal" id="commentModal">
  <div class="comment-sheet">

    <div class="comment-left">
      <!-- foto / video post -->
    </div>

    <div class="comment-right">

      <div class="comment-header">
        <span>Comments</span>
        <button onclick="closeComment()">✖</button>
      </div>

      <div class="comment-list" id="modal-comment-list"></div>

      <div class="comment-input">
        
        <input type="text" id="modal-comment-input" placeholder="Add a comment...">
        <button class="send-btn" onclick="sendModalComment()">Send</button>

      </div>

    </div>

  </div>
</div>



<!-- ================= GLOBAL FOOTER ================= -->
<footer class="footer">
    <div class="footer-content">
        <span>© 2025 Friendify</span>
        <nav class="footer-links">
            <a href="#">About</a>
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
            <a href="#">Contact</a>
        </nav>
    </div>
</footer>


</body>
</html>
