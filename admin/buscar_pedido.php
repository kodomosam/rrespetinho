<?php
session_start();
require_once __DIR__ . '/../app/core/Connection.php';
$pdo = Connection::getInstance();

if (!isset($_SESSION['admin_logado'])) {
    header("Location: login.php");
    exit;
}

$pedido = null;
$itens = [];

if (isset($_GET['id_pedido'])) {
    $id = (int)$_GET['id_pedido'];
    
    // Busca cabeçalho do pedido
    $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
    $stmt->execute([$id]);
    $pedido = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($pedido) {
        // Busca itens do pedido
        $stmtItens = $pdo->prepare("SELECT * FROM itens_pedido WHERE pedido_id = ?");
        $stmtItens->execute([$id]);
        $itens = $stmtItens->fetchAll(PDO::FETCH_ASSOC);
    }
}

$titulo_pagina = "Buscar Pedido";
include 'includes/header.php';
?>

<h2>Buscar Pedido por ID</h2>

<form method="GET" style="margin-bottom: 30px; display: flex; gap: 10px;">
    <input type="number" name="id_pedido" placeholder="Ex: 12345" required style="padding: 10px; border-radius: 5px; border: 1px solid #ddd; width: 200px;">
    <button type="submit" style="background: #c1121f; color: #fff; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Pesquisar</button>
</form>

<?php if ($pedido): ?>
    <div class="pedido-card" style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-left: 5px solid #c1121f;">
        <h3 style="margin-top:0;">Detalhes do Pedido #<?= $pedido['id'] ?></h3>
        <p><strong>Cliente:</strong> <?= htmlspecialchars($pedido['cliente_nome']) ?></p>
        <p><strong>Data/Hora:</strong> <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?></p>
        <p><strong>Status:</strong> <?= $pedido['status'] ?></p>
        
        <hr>
        <h4>Itens do Pedido:</h4>
        <?php foreach ($itens as $i): ?>
            <div style="display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px dashed #eee;">
                <span><?= $i['quantidade'] ?>x <?= htmlspecialchars($i['produto_nome']) ?></span>
                <span>R$ <?= number_format($i['preco_unitario'] * $i['quantidade'], 2, ',', '.') ?></span>
            </div>
        <?php endforeach; ?>
        
        <div style="text-align: right; margin-top: 15px; font-size: 1.2rem; font-weight: bold;">
            Total: R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
        </div>
    </div>
<?php elseif (isset($_GET['id_pedido'])): ?>
    <p style="color: red;">Pedido não encontrado!</p>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>