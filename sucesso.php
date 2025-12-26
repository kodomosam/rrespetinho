<?php
require_once 'app/config.php';

// Obtém o ID do pedido via URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 1. Busca os dados principais do pedido
$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ?");
$stmt->execute([$id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    die("Erro: Pedido não encontrado no sistema.");
}

// 2. Busca os itens detalhados na tabela itens_pedido
$stmtItens = $pdo->prepare("SELECT * FROM itens_pedido WHERE pedido_id = ?");
$stmtItens->execute([$id]);
$itens = $stmtItens->fetchAll(PDO::FETCH_ASSOC);

// 3. Monta a mensagem detalhada para o WhatsApp
$msg_whatsapp = "🍕 *PEDIDO #{$pedido['id']} - DON RAFAELLO* %0A%0A";
$msg_whatsapp .= "✅ *PAGAMENTO VIA PIX REALIZADO* %0A%0A";
$msg_whatsapp .= "*Itens do Pedido:*%0A";

foreach($itens as $item) {
    $subtotal = $item['preco_unitario'] * $item['quantidade'];
    $msg_whatsapp .= "• {$item['quantidade']}x {$item['produto_nome']} (R$ " . number_format($subtotal, 2, ',', '.') . ")%0A";
}

$msg_whatsapp .= "%0A*Total Geral: R$ " . number_format($pedido['total'], 2, ',', '.') . "*%0A";
$msg_whatsapp .= "📍 *Endereço:* {$pedido['endereco']}%0A%0A";
$msg_whatsapp .= "📎 _Estou enviando o comprovante em anexo abaixo..._";

// Link final para o WhatsApp (substitua o número se necessário)
$url_whatsapp = "https://api.whatsapp.com/send?phone=5511951491707&text=" . $msg_whatsapp;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento Pix - RR espetinho</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f7f6; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .container-sucesso { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); max-width: 450px; width: 90%; text-align: center; }
        .titulo { color: #c1121f; margin-bottom: 10px; font-size: 1.8rem; }
        .qrcode { width: 220px; height: 220px; margin: 20px auto; border: 1px solid #eee; padding: 10px; border-radius: 10px; display: block; }
        .chave-pix-box { background: #fff5f5; border: 2px dashed #c1121f; padding: 15px; border-radius: 10px; margin: 20px 0; font-weight: bold; color: #333; word-break: break-all; }
        .btn-enviar { background: #25d366; color: white; padding: 18px 25px; border-radius: 50px; text-decoration: none; font-weight: bold; display: block; font-size: 1.1rem; transition: 0.3s; box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3); }
        .btn-enviar:hover { background: #1ebd5b; transform: translateY(-2px); }
        .lista-itens-resumo { text-align: left; margin: 20px 0; border-top: 1px solid #eee; padding-top: 15px; font-size: 0.95rem; color: #555; }
    </style>
</head>
<body>

<div class="container-sucesso">
    <h2 class="titulo">Pedido Recebido! 🍕</h2>
    <p>Para prepararmos seu lanche, realize o pagamento via <strong>PIX</strong>:</p>

    <img src="public/img/pix-qrcode.png" alt="QR Code PIX" class="qrcode" onerror="this.style.display='none'; alert('Imagem pix-qrcode.png não encontrada na pasta public/img/');">

    <div class="chave-pix-box">
        <small style="color: #c1121f; display: block; margin-bottom: 5px;">CHAVE CNPJ:</small>
        12.345.678/0001-99
    </div>

    <div class="lista-itens-resumo">
        <strong>Resumo do Pedido #<?= $pedido['id'] ?>:</strong>
        <?php foreach($itens as $i): ?>
            <div style="display: flex; justify-content: space-between; margin-top: 5px;">
                <span><?= $i['quantidade'] ?>x <?= htmlspecialchars($i['produto_nome']) ?></span>
                <span>R$ <?= number_format($i['preco_unitario'] * $i['quantidade'], 2, ',', '.') ?></span>
            </div>
        <?php endforeach; ?>
        <div style="text-align: right; margin-top: 10px; font-weight: bold; color: #c1121f; font-size: 1.1rem;">
            TOTAL: R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
        </div>
    </div>

    <p style="font-size: 0.9rem; color: #777; margin-bottom: 25px;">Após pagar, clique abaixo para enviar o <strong>comprovante</strong> e confirmar o pedido.</p>

    <a href="<?= $url_whatsapp ?>" class="btn-enviar">
        <i class="fab fa-whatsapp"></i> ENVIAR COMPROVANTE
    </a>
    
    <p style="margin-top: 20px;"><a href="index.php" style="color: #888; text-decoration: none; font-size: 0.85rem;">Voltar para o início</a></p>
</div>

</body>
</html>