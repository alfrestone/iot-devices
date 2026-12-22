<?php
$host = getenv('DB_HOST');
$user = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME');

$db_connection = mysqli_connect($host,$user,$password,$dbname);

if (!$db_connection) {
    die('Cj the database is down!');
}
mysqli_set_charset($db_connection,'utf8mb4');