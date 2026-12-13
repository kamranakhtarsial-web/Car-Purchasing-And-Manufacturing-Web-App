<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
$link = $scheme.'://'.$host.$uri;

if(!isset($_SESSION['userdata']) && strpos($link, 'login.php') === false){
    redirect('admin/login.php');
    exit;
}
if(isset($_SESSION['userdata']) && strpos($link, 'login.php') !== false){
    redirect('admin/index.php');
    exit;
}
if(isset($_SESSION['userdata']) && (strpos($link, 'index.php') !== false || strpos($link, 'admin/') !== false) && (int)$_SESSION['userdata']['login_type'] !== 1){
    echo "<script>alert('Access Denied!');location.replace('".base_url."');</script>";
    exit;
}
?>
