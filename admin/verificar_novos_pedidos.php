<?php
session_start();
require_once '../app/config.php';

if (!isset($_SESSION['admin_logado'])) {
    exit;
}

try {
    // Conta apenas pedidos com status 'pendente'
    $stmt = $pdo->query("SELECT COUNT(id) as total FROM pedidos WHERE status = 'pendente'");
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode(['total' => $resultado['total']]);
} catch (Exception $e) {
    echo json_encode(['total' => 0]);
}