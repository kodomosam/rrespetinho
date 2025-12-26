<?php
session_start();
require_once 'app/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_SESSION['carrinho'])) {
    $nome = trim($_POST['nome']);
    $whatsapp = trim($_POST['whatsapp']);
    $endereco = trim($_POST['endereco']);
    $total_pedido = 0;

    foreach ($_SESSION['carrinho'] as $item) {
        $total_pedido += $item['preco'] * $item['qtd'];
    }

    try {
        $pdo->beginTransaction();

        // 1. Salva o pedido
        $stmt = $pdo->prepare("INSERT INTO pedidos (cliente_nome, whatsapp, endereco, total, status, data_pedido) VALUES (?, ?, ?, ?, 'PENDENTE', NOW())");
        $stmt->execute([$nome, $whatsapp, $endereco, $total_pedido]);
        $pedido_id = $pdo->lastInsertId();

        // 2. Salva os itens na nova tabela
        foreach ($_SESSION['carrinho'] as $item) {
            $stmtItem = $pdo->prepare("INSERT INTO itens_pedido (pedido_id, produto_nome, quantidade, preco_unitario) VALUES (?, ?, ?, ?)");
            $stmtItem->execute([$pedido_id, $item['nome'], $item['qtd'], $item['preco']]);
        }

        $pdo->commit();
        
        // Limpa o carrinho
        unset($_SESSION['carrinho']);

        // REDIRECIONA PARA A PÁGINA DE SUCESSO/PAGAMENTO
        header("Location: sucesso.php?id=" . $pedido_id);
        exit;

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Erro ao processar: " . $e->getMessage());
    }
}