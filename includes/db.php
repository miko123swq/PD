<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db_name = 'diploma_store';

$connection = mysqli_connect($host, $user, $pass, $db_name);

if (!$connection) {
    die('Connection failed: ' . mysqli_connect_error());
}

?>
