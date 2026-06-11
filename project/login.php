<!-- Author: Maddie Ray Date: 5/2/26 -->
<?php session_start(); ?>
<?php include "header.php"; ?>
<?php include "menu.php"; ?>

<div class = "content">

<h2>Login</h2>

<?php
if(isset($_SESSION['message'])){
    echo "<div class ='message'>" . $_SESSION['message'] . "</div>";
    unset($_SESSION['message']);
}
?>
<form action = "login_action.php" method= "post">
Username: <input type="text" name="username" placeholder="Username" required> <br><br>
Passord: <input type="password" name="password" placeholder="Password" required><br><br>
<input type="submit" value = "Login">
</form>

</div>
<?php include "footer.php"; ?>