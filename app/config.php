<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'castingc_rrespetinhoDES'); // Substitua pelo nome real do banco
define('DB_USER', 'castingc_rrespetinho');
define('DB_PASS', '#86Sjjuxn86sjjuxn');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar: " . $e->getMessage());
}
?>