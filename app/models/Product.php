<?php

require_once __DIR__ . '/../core/Connection.php';

class Product
{
    public static function all()
    {
        $pdo = Connection::getInstance();

        // SQL SIMPLES, SEM COLUNAS QUE PODEM NÃO EXISTIR
        $stmt = $pdo->query("
            SELECT 
                id,
                name,
                description,
                price,
                image
            FROM products
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

