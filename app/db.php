<?php
// Database credentials (this file is in .gitignore -- do not commit it)
$host    = 'localhost';
$dbname  = 'cyberpatriot';
$user    = 'root';
$pass    = 'root';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

$opts = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $opts);
} catch (\PDOException $e) {
    error_log($e->getMessage());
    die('Connection failed');
}
