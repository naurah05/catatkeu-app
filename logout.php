<?php
// File: logout.php
// Proses logout user

session_start();
session_destroy();
header('Location: login.php');
exit;
?>