<?php
session_start();
require_once 'app/config.php';

// 1. Verificação de segurança: Se o carrinho estiver vazio, volta para o cardápio
if (empty($_SESSION['carrinho'])) {
    header("Location: index.php");
    exit;
}

// 2. Cálculo do total do carrinho
$total_geral = 0;
foreach ($_SESSION['carrinho'] as $item) {
    $total_geral += ($item['preco'] * $item['qtd']);
}

// 3. Processamento do formulário (Lógica POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $whatsapp = $_POST['whatsapp'];
    $metodo = "PIX Manual";

    try {
        // Grava o pedido no banco de dados
        $stmt = $pdo->prepare("INSERT INTO pedidos (cliente_nome, whatsapp, total, metodo_pagamento) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $whatsapp, $total_geral, $metodo]);
        
        // Limpa o carrinho após o sucesso
        unset($_SESSION['carrinho']);
        
        // REDIRECIONAMENTO CORRETO: Fica aqui dentro do bloco de sucesso
        header("Location: sucesso.php?nome=" . urlencode($nome) . "&total=" . $total_geral);
        exit; // Impede que o restante do código seja executado
        
    } catch (Exception $e) {
        $erro = "Erro ao gravar pedido: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido - RR Espetinho</title>
    <link rel="stylesheet" href="public/css/style.css?v=<?php echo time(); ?>">
</head>
<body>

<header>
    <div class="container">
        <div class="logo">RR Espetinho</div>
    </div>
</header>

<main class="container">
    <h2 class="title">Finalizar seu Pedido</h2>
    
    <div style="max-width: 500px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; border: 1px solid #eee; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <p style="font-size: 1.2rem; text-align: center;">Total a pagar: <strong style="color: #c1121f;">R$ <?php echo number_format($total_geral, 2, ',', '.'); ?></strong></p>
        
        <?php if(isset($erro)): ?>
            <p style="color: red;"><?php echo $erro; ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Seu Nome Completo:</label>
            <input type="text" name="nome" required style="width:100%; padding:12px; margin:10px 0; border:1px solid #ddd; border-radius: 5px;">
            
            <label>Seu WhatsApp (com DDD):</label>
            <input type="text" name="whatsapp" placeholder="(11) 99999-9999" required style="width:100%; padding:12px; margin:10px 0; border:1px solid #ddd; border-radius: 5px;">
            
            <div style="background: #fff9f9; padding: 15px; border-radius: 5px; border: 1px solid #ffebeb; margin: 20px 0;">
                <p style="margin: 0; color: #333;"><strong>Pagamento:</strong> PIX Manual</p>
                <small style="color: #666;">Você verá a chave PIX na próxima tela.</small>
            </div>

            <button type="submit" class="btn-add" style="background: #28a745; border: none; font-size: 1.1rem;">
                <i class="fas fa-check"></i> Confirmar Pedido
            </button>
        </form>
    </div>
</main>

<footer style="text-align: center; margin-top: 40px; color: #999;">
    <p>&copy; RR Espetinho delivery</p>
</footer>

</body>
</html>