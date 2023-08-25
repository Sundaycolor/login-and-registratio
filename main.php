<?php
require_once 'connect.php';
session_start();
if (!empty($_SESSION['code_login'])) {
    $sql="SELECT * FROM user WHERE user='".$_SESSION['user']."'";
    $result = mysqli_query($sqlconnect, $sql);
    $msg=$result->fetch_all();
    echo "<h2>你好，" . $_SESSION['user'] . "</h2><h3>你的密码是：".$msg[0][1]."</h3><a href='login_out.php'>点击退出</a>";

} else {
    header('Location:login.php');
}
mysqli_close($sqlconnect);