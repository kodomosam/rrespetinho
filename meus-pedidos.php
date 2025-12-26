<?php
// Define codificação para evitar caracteres corrompidos
header('Content-Type: text/html; charset=utf-8');
session_start();
require_once 'app/config.php';

$pedidos = [];
$whatsapp_buscado = "";

// Verifica se o usuário enviou o formulário de busca
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['whatsapp'])) {
    $whatsapp_buscado = $_POST['whatsapp'];
    
    // Limpa caracteres não numéricos para garantir a precisão da busca
    $whatsapp_limpo = preg_replace('/\D/', '', $whatsapp_buscado);
    
    try {
        // Busca os últimos 10 pedidos deste WhatsApp no banco de dados
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE whatsapp LIKE ? ORDER BY data_pedido DESC LIMIT 10");
        $stmt->execute(['%' . $whatsapp_limpo . '%']);
        $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        // Proteção contra Erro 500
        $erro = "Erro ao buscar pedidos no sistema.";
    }
}

include 'includes/header.php'; // Inclui o cabeçalho fixo da pasta includes
?>

<div class="container" style="padding: 20px; min-height: 80vh; font-family: 'Segoe UI', sans-serif;">
    <h2 style="text-align: center; color: #c1121f; margin-bottom: 25px;">
        <i class="fas fa-clipboard-list"></i> Acompanhar Meus Pedidos
    </h2>

    <div style="max-width: 500px; margin: 0 auto 30px; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <form method="POST" action="meus-pedidos.php">
            <label style="display: block; margin-bottom: 8px; font-weight: bold; color: #333;">Informe seu WhatsApp:</label>
            <div style="display: flex; gap: 10px;">
                <input type="text" name="whatsapp" placeholder="(00) 00000-0000" 
                       value="<?php echo htmlspecialchars($whatsapp_buscado, ENT_QUOTES, 'UTF-8'); ?>" required
                       style="flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                <button type="submit" style="background: #28a745; color: white; border: none; padding: 0 20px; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s;">
                    BUSCAR
                </button>
            </div>
            <small style="color: #666; display: block; margin-top: 10px;">Digite os números com DDD para localizar seu histórico.</small>
        </form>
    </div>

    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
        <?php if (empty($pedidos)): ?>
            <p style="text-align: center; color: #666; background: #fff; padding: 20px; border-radius: 8px;">Nenhum pedido encontrado para este número no sistema.</p>
        <?php else: ?>
            <div class="lista-pedidos">
                <?php foreach ($pedidos as $pedido): ?>
                    <div style="background: white; border-radius: 8px; padding: 15px; margin-bottom: 15px; border-left: 5px solid #c1121f; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                            <span style="font-weight: bold; color: #333;">Pedido #<?php echo $pedido['id']; ?></span>
                            <span style="font-size: 0.9rem; color: #888;">
                                <?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?>
                            </span>
                        </div>
                        
                        <div style="margin-bottom: 10px;">
                            <p style="margin: 0; color: #555;"><strong>Total:</strong> R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></p>
                            <p style="margin: 0; color: #555;"><strong>Pagamento:</strong> <?php echo htmlspecialchars($pedido['metodo_pagamento'], ENT_QUOTES, 'UTF-8'); ?></p>
                        </div>

                        <div style="background: #f9f9f9; padding: 12px; border-radius: 5px; display: flex; align-items: center; justify-content: space-between; border: 1px solid #eee;">
                            <span style="font-size: 0.9rem; color: #666;">Status Atual:</span>
                            <strong style="color: #c1121f; text-transform: uppercase; font-size: 0.95rem;">
                                <i class="fas fa-sync-alt fa-spin"></i> 
                                <?php echo htmlspecialchars($pedido['status'] ?? 'Recebido', ENT_QUOTES, 'UTF-8'); ?>
                            </strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
    
    <div style="text-align: center; margin-top: 30px; margin-bottom: 50px;">
        <a href="index.php" style="text-decoration: none; color: #c1121f; font-weight: bold; font-size: 1.1rem;">
            <i class="fas fa-arrow-left"></i> Voltar ao Cardápio
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; // Inclui o rodapé da pasta includes ?>