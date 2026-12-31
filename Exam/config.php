<?php
if (PHP_SAPI === 'cli-server') {
    $host = '127.0.0.1;port=3307';
} else {
    $host = 'localhost';
}

$db = 'np03cs4a250219'; // your username
$user = 'np03cs4a250219';
$pass = 'C5URp4Q4ks6ifJ'; // from your login email
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
