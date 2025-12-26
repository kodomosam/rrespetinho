<?php
session_start();
require_once '../app/config.php';

if (!isset($_SESSION['admin_logado'])) {
    header("Location: login.php");
    exit;
}

$mes = date('m');
$ano = date('Y');
$titulo_pagina = "Faturamento Mensal";
include 'includes/header.php';

$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE MONTH(data_pedido) = ? AND YEAR(data_pedido) = ? AND status = 'finalizado' ORDER BY data_pedido DESC");
$stmt->execute([$mes, $ano]);
$vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_mes = array_sum(array_column($vendas, 'total'));
?>

<div class="resumo-card" style="background: #fff; padding: 20px; border-radius: 10px; border-top: 5px solid #c1121f; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <h3 style="margin:0; color:#666;">Faturamento Mensal (<?= date('m/Y') ?>)</h3>
    <h1 style="margin:10px 0; color:#c1121f;">R$ <?= number_format($total_mes, 2, ',', '.') ?></h1>
    <p style="margin:0; color:#888;"><strong><?= count($vendas) ?></strong> vendas finalizadas no mês.</p>
</div>

<div style="background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow-x: auto;">
    <table style="width:100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; text-align: left;">
                <th style="padding:12px;">Data e Hora</th>
                <th>Cliente</th>
                <th>Pagamento</th>
                <th style="text-align:right; padding:12px;">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($vendas as $v): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding:12px;"><?= date('d/m/Y H:i', strtotime($v['data_pedido'])) ?></td>
                <td><?= htmlspecialchars($v['cliente_nome']) ?></td>
                <td><?= !empty($v['metodo_pagamento']) ? $v['metodo_pagamento'] : 'N/A' ?></td>
                <td style="text-align:right; padding:12px; font-weight:bold; color:#c1121f;">R$ <?= number_format($v['total'], 2, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>