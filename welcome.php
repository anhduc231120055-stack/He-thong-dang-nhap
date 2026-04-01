<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Chào mừng, <?php echo $_SESSION['user']; ?>!</h2>
        <p>Bạn đã đăng nhập thành công vào hệ thống.</p>

        <div class="btn-group">
            <a href="#" class="btn">Trang chính</a>
            <a href="logout.php" class="btn logout">Đăng xuất</a>
        </div>
    </div>
</div>

</body>
</html>