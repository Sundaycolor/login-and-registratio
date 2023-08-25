<?php
session_start();
if (!empty($_SESSION['code_login'])) {
    header('Location:main.php');
}
if (!empty($_POST['user'])) {
    if (!empty($_POST['pw'])) {
        require_once 'connect.php';
        $user = addslashes($_POST['user']);
        $pw = addslashes($_POST['pw']);
        $sql = "SELECT * FROM user WHERE user='$user'";
        $result = mysqli_query($sqlconnect, $sql);
        $num = mysqli_num_rows($result);
        if ($num >= 1) {
            echo '已存在用户名';
            echo "<a href='register.php'>点击返回</a>";
        } else {
            $sql = "INSERT INTO user(user,pw) VALUES ('$user','$pw')";
            $result = mysqli_query($sqlconnect, $sql);
            $sql = "SELECT * FROM user WHERE user='$user'";
            $result = mysqli_query($sqlconnect, $sql);
            $num = mysqli_num_rows($result);
            if ($num >= 1) {
                echo '注册成功';
                echo "<a href='login.php'>点击登录</a>";
            } else {
                echo '注册失败';
                echo "<a href='register.php'>点击返回</a>";
            }

        }
        mysqli_close($sqlconnect);//关闭连接
    }
} else {
    echo '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>注册</title>
</head>
<body>
<h1>注册</h1>
<form action="register.php" method="post">
    id<br>
    <input type="text" name="user" value="">
    <br>
pw<br>
    <input type="text" name="pw" value="">
    <br><br>
    <input type="submit" value="注册">
</form>
</body>
</html>';
}