<?php
session_start();
if (!empty($_SESSION['code_login'])) {
    header('Location:main.php');
}
if (!empty($_POST['user'])) {
    if (!empty($_POST['pw'])) {
        require_once 'connect.php';
        $user = $_POST['user'];
        $user = addslashes($user);//对其转义，防止SQL注入
        $pw = $_POST['pw'];
        $pw = addslashes($pw);
        $sql = "SELECT * FROM user WHERE user='$user' AND pw='$pw'";
        $result = mysqli_query($sqlconnect, $sql);
        $num = mysqli_num_rows($result);
        if ($num == 0) {
            echo '登录失败';
            echo "<a href='login.php'>点击返回</a>";
        } else {
            $_SESSION['code_login'] = true;
            $_SESSION['user'] = $user;
            header('Location:main.php');
        }
        mysqli_close($sqlconnect);//关闭连接
    }
} else {
    echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>登录</title>
</head>
<body>
<h1>登录</h1>
<form action="login.php" method="post">
    user<br>
    <input type="text" name="user" value="">
    <br>
密码<br>
    <input type="password" name="pw" value="">
    <br><br>
    <input type="submit" value="登录">
</form>
</body>
</html>';
}
