<!DOCTYPE html>

<html lang="en">
<head>
    <title>Login</title>
</head>

<?php
session_start();
$username = $_POST['username'];
$password = $_POST['password'];

if($username == 'LeMinhHieu' && $password == '106205555'){
    $_SESSION['user'] = $username;
    header('Location: welcome.php');
}
else{
    echo "Invalid login. <a href='login.php'>Try again</a>";
}
?>
</html>
