<?php


DEFINE('DB_USER', 'root');
DEFINE('DB_PASSWORD', '');
DEFINE('DB_HOST', 'localhost');
DEFINE('DB_NAME', 'db_lab_018_033');

$dbc = @mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME) 
        OR die ('cloud not connet to MySQL: ' . mysqli_connect_error());


mysqli_set_charset($dbc , 'utf8');