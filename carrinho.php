<?php
session_start();
require_once 'app/config.php';

// Inicializa o carrinho se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Lógica para remover item
if (isset($_GET['remover'])) {
    $id_remover = $_GET['remover'];
    if (isset($_SESSION['carrinho'][$id_remover])) {
        unset($_SESSION['carrinho'][$id_remover]);
    }
    header("Location: carrinho.php");
    exit;
}

$total_geral = 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seu Pedido - RR Espetinho</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --vermelho: #c1121f;
            --verde: #28a745;
            --cinza-fundo: #f4f4f4;
        }

        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: var(--cinza-fundo); margin: 0; padding: 0; color: #333; }
        header { background: var(--vermelho); color: white; padding: 20px; text-align: center; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        header h1 { margin: 0; font-size: 1.5rem; }

        .container { width: 95%; max-width: 800px; margin: 20px auto; }
        .voltar { text-decoration: none; color: var(--vermelho); font-weight: bold; display: inline-block; margin-bottom: 15px; font-size: 0.9rem; }

        .card { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #333; border-bottom: 2px solid var(--cinza-fundo); padding-bottom: 10px; }

        /* Tabela Responsiva */
        .carrinho-tabela { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .carrinho-tabela th { text-align: left; padding: 12px; background: var(--cinza-fundo); font-size: 0.9rem; }
        .carrinho-tabela td { padding: 12px; border-bottom: 1px solid #eee; font-size: 0.95rem; }
        
        .btn-remove { color: #dc3545; text-decoration: none; font-size: 1.2rem; }

        .total-container { text-align: right; margin: 20px 0; font-size: 1.2rem; font-weight: bold; color: var(--vermelho); }

        /* Formulário */
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: 600; font-size: 0.9rem; }
        .form-group input, .form-group textarea { 
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; 
            font-size: 1rem; box-sizing: border-box; font-family: inherit;
        }
        .form-group textarea { resize: vertical; min-height: 80px; }

        .btn-whatsapp { 
            background: var(--verde); color: white; border: none; padding: 16px; 
            width: 100%; border-radius: 8px; font-size: 1.1rem; font-weight: bold; 
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;
            transition: background 0.3s;
        }
        .btn-whatsapp:hover { background: #218838; }

        /* Ajustes para Telas Pequenas (Mobile) */
        @media (max-width: 600px) {
            .carrinho-tabela thead { display: none; } /* Esconde o topo da tabela */
            .carrinho-tabela tr { display: block; margin-bottom: 15px; border: 1px solid #eee; border-radius: 8px; padding: 10px; }
            .carrinho-tabela td { display: flex; justify-content: space-between; align-items: center; border: none; padding: 5px 0; }
            .carrinho-tabela td::before { content: attr(data-label); font-weight: bold; color: #666; }
            .total-container { text-align: center; background: #fff5f5; padding: 15px; border-radius: 8px; }
        }
    </style>
</head>
<body>

<header>
    <h1>RR Espetinho</h1>
</header>

<div class="container">
    <a href="index.php" class="voltar"><i class="fas fa-arrow-left"></i> Continuar Comprando</a>
    
    <div class="card">
        <h2>Seu Pedido</h2>

        <?php if (!empty($_SESSION['carrinho'])): ?>
            <table class="carrinho-tabela">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qtd</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['carrinho'] as $id => $item): 
                        $sub = $item['preco'] * $item['qtd'];
                        $total_geral += $sub;
                    ?>
                    <tr>
                        <td data-label="Item"><strong><?php echo htmlspecialchars($item['nome']); ?></strong></td>
                        <td data-label="Qtd"><?php echo $item['qtd']; ?></td>
                        <td data-label="Subtotal">R$ <?php echo number_format($sub, 2, ',', '.'); ?></td>
                        <td>
                            <a href="carrinho.php?remover=<?php echo $id; ?>" class="btn-remove" title="Remover item">
                                <i class="fas fa-times-circle"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-container">
                Total: R$ <?php echo number_format($total_geral, 2, ',', '.'); ?>
            </div>

            <form action="finalizar-pedido.php" method="POST">
                <div class="form-group">
                    <label for="nome">Seu Nome:</label>
                    <input type="text" name="nome" id="nome" placeholder="Como quer ser chamado?" required>
                </div>
                <div class="form-group">
                    <label for="whatsapp">WhatsApp:</label>
                    <input type="tel" name="whatsapp" id="whatsapp" placeholder="(00) 00000-0000" required>
                </div>
                <div class="form-group mb-3">
                    <label for="cep">CEP:</label>
                    <input type="text" id="cep" name="cep" class="form-control" placeholder="00000-000" maxlength="9">
                    <small id="cep-status" class="text-muted"></small>
                </div>
                <div class="form-group mb-3">
                    <label for="endereco">Endereço Completo:</label>
                    <textarea name="endereco" id="endereco" placeholder="Rua, número, bairro e referência" required></textarea>
                </div>
                
                <button type="submit" class="btn-whatsapp">
                    <i class="fab fa-whatsapp"></i> CONCLUIR PEDIDO NO WHATSAPP
                </button>
            </form>

        <?php else: ?>
            <div style="text-align:center; padding: 40px 0;">
                <i class="fas fa-shopping-basket" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                <p>Seu carrinho está vazio.</p>
                <br>
                <a href="index.php" class="btn-whatsapp" style="text-decoration:none; background: var(--vermelho);">Ver Cardápio</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<script>
document.getElementById('cep').addEventListener('blur', function() {
    const cep = this.value.replace(/\D/g, ''); // Remove caracteres não numéricos
    const status = document.getElementById('cep-status');
    const campoEndereco = document.getElementById('endereco');

    if (cep.length === 8) {
        status.innerText = "Buscando...";
        
        fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(dados => {
                if (!dados.erro) {
                    // Formata o endereço: Rua, Bairro - Cidade/UF
                    const logradouro = dados.logradouro;
                    const bairro = dados.bairro;
                    const cidade = dados.localidade;
                    const uf = dados.uf;
                    
                    campoEndereco.value = `${logradouro}, \nBairro: ${bairro}\n${cidade} - ${uf}\nNúmero: `;
                    status.innerText = "";
                    
                    // Coloca o foco no campo de endereço para o usuário digitar o número
                    campoEndereco.focus();
                } else {
                    status.innerText = "CEP não encontrado.";
                    status.classList.add('text-danger');
                }
            })
            .catch(error => {
                status.innerText = "Erro ao buscar CEP.";
                console.error('Erro:', error);
            });
    }
});

// Máscara simples para o campo CEP (opcional)
document.getElementById('cep').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length > 5) {
        value = value.substring(0, 5) + '-' + value.substring(5, 8);
    }
    e.target.value = value;
});
</script>
</body>
</html>