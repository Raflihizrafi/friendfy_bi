<?php
include "../config/db.php";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($q);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user;
        header("Location: ../index.php");
        exit;
    } else {
        $error = "Username or password incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login | Friendify</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    font-family:Poppins, Arial, sans-serif;
}

body{
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#4f46e5,#22c55e);
}

.login-card{
    width:360px;
    background:#fff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.15);
    text-align:center;
}

.login-card h2{
    margin-bottom:5px;
    color:#111;
}

.login-card p.subtitle{
    font-size:13px;
    color:#666;
    margin-bottom:20px;
}

.login-card input{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border-radius:10px;
    border:1px solid #ddd;
    font-size:14px;
}

.login-card input:focus{
    outline:none;
    border-color:#4f46e5;
}

.login-card button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:12px;
    background:#4f46e5;
    color:#fff;
    font-size:15px;
    font-weight:500;
    cursor:pointer;
    transition:.3s;
}

.login-card button:hover{
    opacity:.9;
    transform:translateY(-1px);
}

.login-card .error{
    background:#fee2e2;
    color:#991b1b;
    padding:8px;
    border-radius:8px;
    font-size:13px;
    margin-bottom:12px;
}

.login-card .register{
    margin-top:15px;
    font-size:13px;
}

.login-card .register a{
    color:#4f46e5;
    text-decoration:none;
    font-weight:500;
}

.login-card .register a:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="login-card">
    <h2>Friendify</h2>
    <p class="subtitle">Simple social media for positive connection</p>

    <?php if(isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <div class="register">
        Don’t have an account? <a href="register.php">Register</a>
    </div>
</div>

</body>
</html>
