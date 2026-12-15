<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_lab_018_033";

$dbc = mysqli_connect($host, $user, $pass, $db) OR die('Could not connect to MySQL: ' . mysqli_connect_error());
mysqli_set_charset($dbc, 'utf8');


$conn = $dbc;