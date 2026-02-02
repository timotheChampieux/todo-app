<?php
$host = 'localhost';
$db   = 'todo_db';
$user = 'root';
$pass = ''; // Sur MAMP, c'est souvent 'root'

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}