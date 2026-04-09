<?php

$host = "localhost";
$dbname = "sistema_nomina";
$user = "root";
$pass = "123456";
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;port=3306;dbname=$dbname;charset=$charset";

try {

    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (\PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}