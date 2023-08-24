<?php
session_start();
if(!empty($_SESSION['code_login'])){
    echo "<h2>你好，".$_SESSION['user']."</h2><a href='login_out.php'>点击退出</a>";

}else{
    header('Location:login.php');
}
