<!-- Author: Maddie Ray Date: 5/2/26 -->
<?php
session_start();
$_SESSION = [];

session_destroy();
session_start();
$_SESSION['message']="logged out successfully!";
header("Location: index.php");
exit();