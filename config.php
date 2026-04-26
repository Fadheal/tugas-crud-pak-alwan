<?php
# Connection

$dbHost = 'localhost';
$dbName = 'warung';
$dbUser = 'root';
$dbPass = '';

$db = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName) or die(mysqli_error($db));
?>