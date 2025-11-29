<?php
session_start();
$_SESSION = [];
session_unset();
session_destroy(); //membunuh session agar session yang kita punya mati, karena session punya batas waktunya


header("Location: login.php");
exit;


?>