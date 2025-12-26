<?php
session_start();
require_once '../app/config.php';

// Proteção: verifica se o administrador está logado
if (!isset($_SESSION['admin_logado'])) {
    header("Location: login.php");
    exit;
}

// Busca todos os pedidos com status 'finalizado'
try {
    $stmt = $pdo->query("SELECT * FROM pedidos WHERE status = 'finalizado' ORDER BY data_pedido DESC");
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Erro ao carregar pedidos: " . $e->getMessage());
}

$titulo_pagina = "Pedidos Finalizados - Don Rafaello";
include 'includes/header.php'; //
?>

<div class="admin-dashboard">
    <h2 style="margin-bottom: 25px;"><i class="fas fa-check-double"></i> Histórico de Pedidos Finalizados</h2>

    <div class="grid-pedidos">
        <?php foreach ($pedidos as $p): ?>
        <div class="pedido-card" style="border-left: 6px solid #28a745; background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <strong style="font-size: 1.1rem;">#<?= $p['id'] ?> - <?= htmlspecialchars($p['cliente_nome']) ?></strong><br>
                    <small style="color: #666;"><i class="far fa-clock"></i> <?= date('d/m/Y H:i', strtotime($p['data_pedido'])) ?></small>
                </div>
                <span style="background: #28a745; color: #fff; padding: 5px 10px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase;">
                    FINALIZADO
                </span>
            </div>

            <div style="margin: 15px 0; background: #fdfdfd; padding: 10px; border-radius: 5px; border: 1px solid #eee;">
                <?php 
                $stmtItens = $pdo->prepare("SELECT * FROM itens_pedido WHERE pedido_id = ?");
                $stmtItens->execute([$p['id']]);
                $itens = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

                foreach ($itens as $i): ?>
                    <div class="item-linha" style="display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px dashed #eee; font-size: 0.9rem;">
                        <span><?= $i['quantidade'] ?>x <?= htmlspecialchars($i['produto_nome']) ?></span>
                        <span>R$ <?= number_format($i['preco_unitario'] * $i['quantidade'], 2, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px;">
                <div style="font-size: 1.1rem;">
                    <strong>Total Pago: <span style="color: #c1121f;">R$ <?= number_format($p['total'], 2, ',', '.') ?></span></strong>
                </div>
                <div style="color: #666; font-size: 0.85rem;">
                    <i class="fas fa-info-circle"></i> Pedido Arquivado
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($pedidos)): ?>
            <p style="text-align: center; padding: 40px; color: #888;">Nenhum pedido finalizado encontrado.</p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>