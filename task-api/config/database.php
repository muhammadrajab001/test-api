<?php
$host = 'localhost'; 
$dbname = 'test-api'; 
$username = 'root'; 
$password = '12345'; 
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname",  $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}
?>