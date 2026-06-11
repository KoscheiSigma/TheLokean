<!-- Author: Maddie Ray Date: 5/2/26 -->
<?php
session_start();
include "db.php";
$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username=?";
$stmt = $conn->prepare($sql);
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if($user && password_verify($password, $user['password'])){
        $_SESSION['logged_in'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['message'] = "Login successful!";
        header("Location: index.php");
        exit();
    
}
$_SESSION['message'] = "invalid username/password";
header("Location: login.php");
exit();