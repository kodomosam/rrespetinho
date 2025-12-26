<?php
session_start();
require_once '../app/config.php';

if (!isset($_SESSION['admin_logado'])) {
    header("Location: login.php");
    exit;
}

$produto = null;
$busca_feita = false;

if (isset($_GET['id_produto']) && !empty($_GET['id_produto'])) {
    $id_produto = (int)$_GET['id_produto'];
    $busca_feita = true;

    $stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
    $stmt->execute([$id_produto]);
    $produto = $stmt->fetch(PDO::FETCH_ASSOC);
}

$titulo_pagina = "Buscar Produto por ID";
include 'includes/header.php';
?>

<h2 style="margin-bottom: 20px;"><i class="fas fa-search"></i> Pesquisar Produto no Cardápio</h2>

<div class="search-container" style="background: #fff; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <form action="buscar_produto.php" method="GET" style="display: flex; gap: 10px;">
        <input type="number" name="id_produto" class="input-search" placeholder="Digite o ID do produto (ex: 10)" 
               value="<?= $_GET['id_produto'] ?? '' ?>" required 
               style="width: 70%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
        <button type="submit" class="btn-search" 
                style="padding: 12px 25px; background: #c1121f; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
            PESQUISAR
        </button>
    </form>
</div>

<?php if ($busca_feita): ?>
    <?php if ($produto): ?>
        <div class="produto-card-detalhe" style="background: #fff; border-radius: 12px; display: flex; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); max-width: 800px; margin: 0 auto;">
            <div style="width: 300px; height: 300px;">
                <img src="../public/img/<?= $produto['imagem'] ?>" 
                     style="width: 100%; height: 100%; object-fit: cover;" 
                     onerror="this.src='../public/img/padrao.jpg'">
            </div>
            <div style="padding: 30px; flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="margin: 0; font-size: 1.5rem;"><?= htmlspecialchars($produto['nome']) ?></h3>
                    <span style="background: #eee; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase;">
                        ID #<?= $produto['id'] ?> - <?= $produto['categoria'] ?>
                    </span>
                </div>
                
                <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">
                    <?= htmlspecialchars($produto['descricao']) ?>
                </p>
                
                <div style="font-size: 1.8rem; font-weight: bold; color: #c1121f; margin-bottom: 25px;">
                    R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                </div>
                
                <div style="display: flex; gap: 10px; border-top: 1px solid #eee; padding-top: 20px;">
                    <a href="produtos_editar.php?id=<?= $produto['id'] ?>" 
                       style="background: #17a2b8; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold;">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                    <a href="excluir_produto.php?id=<?= $produto['id'] ?>" 
                       style="background: #c1121f; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold;"
                       onclick="return confirm('Deseja realmente excluir este produto?')">
                        <i class="fas fa-trash"></i> Excluir
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 40px; background: #fff; border-radius: 10px; color: #c1121f;">
            <i class="fas fa-exclamation-triangle fa-3x"></i>
            <p style="margin-top: 15px; font-weight: bold;">O produto com ID #<?= htmlspecialchars($id_produto) ?> não foi encontrado.</p>
        </div>
    <?php endif; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>