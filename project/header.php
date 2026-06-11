<!-- Author: Maddie Ray Date: 3/7/26 -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>The Lokean</title>
    <link rel="stylesheet" type="text/css" href="std.css">
</head>
<body>
    <div class="header">
    <h1>The Lokean</h1>
<div class= "log-box">
<?php 
if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true){
    echo "<div class=login> Welcome "  . $_SESSION['username'] . "!</div>";
    echo "<div class=logout> <a href='logout_action.php'>Logout</a></div>";
}
?>
</div>

    <img src="ygg.jpg" alt="Logo" class="logo">
</div>
            