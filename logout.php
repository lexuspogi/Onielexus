<?php
require 'config.php';
$_SESSION = [];
session_destroy();
header("Location: Login.php");
exit;  
?>