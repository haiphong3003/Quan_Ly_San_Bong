<?php
session_start();
require_once 'class/clslogin.php';

$login = new Login();
$login->logout(); // Gọi hàm logout từ clslogin.php
?>