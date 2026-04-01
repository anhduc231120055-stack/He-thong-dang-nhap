<?php include "config.php"; session_start(); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Đăng Nhập</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Đăng Nhập</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Đăng nhập</button>
    <p>Chưa có tài khoản? <a href="register.php">Đăng ký</a></p>
</form>

<?php
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $username;
            echo "<p class='success'>Đăng nhập thành công!</p>";
            header("refresh:2; url=welcome.php");
        } else {
            echo "<p class='error'>Sai mật khẩu!</p>";
        }
    } else {
        echo "<p class='error'>User không tồn tại!</p>";
    }
}
?>

</body>
</html>