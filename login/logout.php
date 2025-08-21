<?php
session_start();
session_destroy();
session_start();
$_SESSION['logout_success'] = "Anda telah logout dengan aman.";
header("Location: login.php");
exit();
