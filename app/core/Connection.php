<?php
// app/core/Connection.php - Versão 2.1
class Connection {
    private static $instance;

    public static function getInstance() {
        if (!self::$instance) {
            $config = require __DIR__ . '/../config/database.php';
            try {
                $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
                self::$instance = new PDO($dsn, $config['user'], $config['pass'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . $config['charset']
                ]);
            } catch (PDOException $e) {
                die("Erro técnico na conexão. Verifique o database.php.");
            }
        }
        return self::$instance;
    }
}