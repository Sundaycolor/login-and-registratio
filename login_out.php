<?php
session_start();
$_SESSION['code_login'] = null;
$_SESSION['user'] = null;
header('Location:login.php');