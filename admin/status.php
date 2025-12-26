<?php
// v1.1 - status.php - Correção de Loop no Redirecionamento
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Libera a sessão imediatamente para o servidor aceitar o redirecionamento
session_write_close(); 

require_once '../app/config.php';

$id = $_GET['id'] ?? null;
$novoStatus = $_GET['novo'] ?? null;

if ($id && $novoStatus) {
    // Mapeia o status vindo do botão para o padrão do banco
    $statusGravacao = ($novoStatus == 'entrega') ? 'saiu_entrega' : 'finalizado';
    
    try {
        $stmt = $pdo->prepare("UPDATE pedidos SET status = ? WHERE id = ?");
        $stmt->execute([$statusGravacao, $id]);
        
        // Redireciona de volta para a gestão de pedidos
        header("Location: index.php?msg=status_atualizado");
        exit;
    } catch (PDOException $e) {
        die("Erro ao atualizar: " . $e->getMessage());
    }
}
?>