<?php include "config.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Đăng ký</h2>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="register">Đăng ký</button>
    <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
</form>

<?php
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
    
    if ($conn->query($sql)) {
        echo "<p class='success'>Đăng ký thành công!</p>";
        header("refresh:2; url=login.php");
    } else {
        echo "<p class='error'>Lỗi: Username đã tồn tại!</p>";
    }
}
?>

</body>
</html>