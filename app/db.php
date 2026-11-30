<?php
// Database credentials
$host = 'localhost';
$dbname = 'cyberpatriot';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;
dbname=$dbname;
charset=$charset";
$opts = [
PDO::ATTR_ERRMODE =>
PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE
=> PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES
=> false,
];
try {
$pdo = new PDO(
$dsn,$user,$pass,$opts);
} catch (\PDOException $e){
die('Connection failed');
}
php?>
