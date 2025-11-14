<?php
/*
---------------------------------------------
Universidad Libre - Cali
Programación Web - Corte 3
Autor: Andrés Felipe Martínez Veloza - Código: 2316613
---------------------------------------------
*/

$host = '127.0.0.1';
$db   = 'educar';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

session_start();
$pdo = new PDO($dsn, $user, $pass, $options);
?>