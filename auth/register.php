<?php
include "../config/db.php";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Username already used";
    } else {
        mysqli_query($conn, "
            INSERT INTO users (username, email, password)
            VALUES ('$username','$email','$password')
        ");
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register | Friendify</title>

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

.register-card{
    width:380px;
    background:#fff;
    padding:30px;
    border-radius:16px;
    box-shadow:0 20px 40px rgba(0,0,0,.15);
    text-align:center;
}

.register-card h2{
    margin-bottom:6px;
    color:#111;
}

.register-card p.subtitle{
    font-size:13px;
    color:#666;
    margin-bottom:20px;
}

.register-card input{
    width:100%;
    padding:12px;
    margin-bottom:12px;
    border-radius:10px;
    border:1px solid #ddd;
    font-size:14px;
}

.register-card input:focus{
    outline:none;
    border-color:#4f46e5;
}

.register-card button{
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

.register-card button:hover{
    opacity:.9;
    transform:translateY(-1px);
}

.register-card .error{
    background:#fee2e2;
    color:#991b1b;
    padding:8px;
    border-radius:8px;
    font-size:13px;
    margin-bottom:12px;
}

.register-card .login-link{
    margin-top:15px;
    font-size:13px;
}

.register-card .login-link a{
    color:#4f46e5;
    text-decoration:none;
    font-weight:500;
}

.register-card .login-link a:hover{
    text-decoration:underline;
}
</style>
</head>
<body>

<div class="register-card">
    <h2>Join Friendify</h2>
    <p class="subtitle">Create your account</p>

    <?php if(isset($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="register">Register</button>
    </form>

    <div class="login-link">
        Already have an account? <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>
