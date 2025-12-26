<?php

require_once dirname(__DIR__) . '/core/Connection.php';

class Order
{
    public static function all()
    {
        $pdo = Connection::getInstance();

        $stmt = $pdo->query("
            SELECT * 
            FROM orders
            ORDER BY created_at DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function updateStatus($id, $status)
    {
        $pdo = Connection::getInstance();

        $stmt = $pdo->prepare("
            UPDATE orders 
            SET status = ? 
            WHERE id = ?
        ");

        return $stmt->execute([$status, $id]);
    }
}

