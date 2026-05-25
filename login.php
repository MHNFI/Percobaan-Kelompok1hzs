<?php
session_start();

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    if(isset($_SESSION['user']) && isset($_SESSION['pass'])){
        if($username == $_SESSION['user'] && $password == $_SESSION['pass']){
            $_SESSION['login'] = true;
            $_SESSION['username'] = $username;
            header("Location: Dashboard.php");
            exit;
        }else{
            echo "<script>alert('Username / password salah!');</script>";
        }
    }else{
        echo "<script>alert('Belum ada akun, silakan register dulu!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card p-4 shadow-sm" style="width:350px;border-radius:20px;">
        <h4 class="fw-bold mb-3 text-center">Login MBG</h4>
        <form method="POST">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
            <button class="btn btn-success w-100" name="login">Login</button>
        </form>
        <a href="register.php" class="text-center mt-3 d-block">
        Register jika belum memiliki akun
        </a>
    </div>
</body>
</html>