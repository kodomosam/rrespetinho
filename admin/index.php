<?php
// v1.7 - RR Espetinho ADMIN - Fix 409 + Alerta Sonoro
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// v1.7: LIBERAÇÃO IMEDIATA DA SESSÃO PARA EVITAR LOOP NO NAVEGADOR
$admin_logado = isset($_SESSION['admin_logado']);
session_write_close(); 

if (!$admin_logado) {
    header("Location: login.php");
    exit;
}

require_once '../app/config.php';

// Busca pedidos pendentes ou em entrega
try {
    $stmt = $pdo->query("SELECT * FROM pedidos WHERE status IN ('pendente', 'saiu_entrega', 'ENTREGA') ORDER BY data_pedido DESC LIMIT 50");
    $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Erro ao carregar pedidos: " . $e->getMessage());
}

$titulo_pagina = "Gestão de Pedidos";
include 'includes/header.php';
?>

<audio id="somAlerta" src="https://assets.mixkit.co/active_storage/sfx/2358/2358-preview.mp3" preload="auto"></audio>

<div class="container py-4">
    <h2 style="margin-bottom: 25px;"><i class="fas fa-shopping-basket text-danger"></i> Gestão de Pedidos</h2>

    <div class="grid-pedidos">
        <?php foreach ($pedidos as $p): 
            $st = strtolower($p['status']);
            // v1.7: Cores sincronizadas com a identidade visual aprovada
            $corStatus = ($st == 'pendente') ? '#ffc107' : '#2fb0c9';
            $labelStatus = ($st == 'pendente') ? 'PENDENTE' : 'SAIU ENTREGA';
        ?>
        <div class="pedido-card" style="border-left: 6px solid <?= $corStatus ?>; background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
            
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <strong style="font-size: 1.15rem; color: #333;">#<?= $p['id'] ?> - <?= htmlspecialchars($p['cliente_nome']) ?></strong><br>
                    <small style="color: #888;"><i class="far fa-clock"></i> <?= date('d/m/Y H:i', strtotime($p['data_pedido'])) ?></small>
                </div>
                <span style="background: <?= $corStatus ?>; color: #fff; padding: 6px 12px; border-radius: 4px; font-size: 0.75rem; font-weight: bold;">
                    <?= $labelStatus ?>
                </span>
            </div>

            <div style="margin: 18px 0; background: #fdfdfd; padding: 12px; border-radius: 6px; border: 1px solid #eee;">
                <?php 
                $stmtItens = $pdo->prepare("SELECT * FROM itens_pedido WHERE pedido_id = ?");
                $stmtItens->execute([$p['id']]);
                $itens = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

                foreach ($itens as $i): ?>
                    <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #ddd; font-size: 0.95rem; color: #444;">
                        <span><?= $i['quantidade'] ?>x <?= htmlspecialchars($i['produto_nome']) ?></span>
                        <span style="font-weight: 500;">R$ <?= number_format($i['preco_unitario'] * $i['quantidade'], 2, ',', '.') ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center;">
                <strong style="font-size: 1.1rem;">Total: <span style="color: #c1121f;">R$ <?= number_format($p['total'], 2, ',', '.') ?></span></strong>
                <div class="acoes-status">
                    <?php if ($st == 'pendente'): ?>
                        <a href="status.php?id=<?= $p['id'] ?>&novo=entrega" class="btn-status" style="background: #2fb0c9; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 0.85rem; text-transform: uppercase;">Enviar p/ Entrega</a>
                    <?php else: ?>
                        <a href="status.php?id=<?= $p['id'] ?>&novo=finalizado" class="btn-status" style="background: #28a745; color: #fff; text-decoration: none; padding: 10px 18px; border-radius: 6px; font-weight: bold; font-size: 0.85rem; text-transform: uppercase;">Finalizar Pedido</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    let totalAnterior = -1;

    function verificarNovosPedidos() {
        fetch('verificar_novos_pedidos.php')
            .then(response => response.json())
            .then(data => {
                let totalAtual = parseInt(data.total);

                if (totalAnterior !== -1 && totalAtual > totalAnterior) {
                    const som = document.getElementById('somAlerta');
                    if(som) {
                        som.play().catch(e => console.log("Aguardando interação para som."));
                    }
                    
                    alert("📢 NOVO PEDIDO RECEBIDO NO RR ESPETINHO!");
                    location.reload(); 
                }
                totalAnterior = totalAtual;
            })
            .catch(err => console.error("Erro na verificação automática:", err));
    }

    // Verifica a cada 30 segundos
    setInterval(verificarNovosPedidos, 30000);
    verificarNovosPedidos();
</script>

<?php include 'includes/footer.php'; ?>