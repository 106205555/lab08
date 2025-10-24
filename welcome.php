<!DOCTYPE html>

<html lang="en">
<head>
    <title>Welcome</title>
</head>

<?php
session_start();
include 'header.inc';

if(isset($_SESSION['user'])){
    echo "Welcome, " .$_SESSION['user'];
}
else{
    header('Location: login.html');
}

include 'footer.inc';
?>
</html>
