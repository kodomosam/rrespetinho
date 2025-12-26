<?php
// v3.1 - RR Espetinho - Restauração de Layout em Card
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Liberação de sessão para evitar erro 409 Conflict
$logado = isset($_SESSION['admin_logado']);
session_write_close();

if (!$logado) {
    header("Location: login.php");
    exit;
}

require_once '../app/config.php';

try {
    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome ASC");
    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao carregar produtos: " . $e->getMessage());
}

$titulo_pagina = "Gerenciar Produtos";
include 'includes/header.php';
?>

<style>
    /* Estilos v3.1 para restaurar o Card */
    .card-container {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 25px;
        margin-bottom: 40px;
    }
    .table img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #eee;
    }
    .btn-acao {
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        display: inline-block;
        margin: 0 2px;
    }
    .preco-destaque {
        color: #c1121f;
        font-weight: bold;
    }
    #inputBusca {
        border-radius: 8px;
        padding: 12px 15px;
        border: 1px solid #ddd;
        width: 100%;
        margin-bottom: 20px;
    }
</style>

<div class="card-container">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin:0; color: #333;"><i class="fas fa-boxes text-danger"></i> Gerenciar Produtos</h2>
        <a href="produtos_novo.php" style="background:#28a745; color:#fff; text-decoration:none; padding:12px 25px; border-radius:8px; font-weight:bold; font-size: 0.9rem;">
            <i class="fas fa-plus-circle"></i> NOVO PRODUTO
        </a>
    </div>

    <input type="text" id="inputBusca" placeholder="Pesquisar produto pelo nome...">

    <div class="table-responsive">
        <table class="table" id="tabelaProdutos" style="width:100%; border-collapse:collapse;">
            <thead style="background:#fdfdfd; border-bottom: 2px solid #f1f1f1;">
                <tr>
                    <th style="padding:15px; text-align:left; color: #666;">Foto</th>
                    <th style="padding:15px; text-align:left; color: #666;">Nome</th>
                    <th style="padding:15px; text-align:left; color: #666;">Preço</th>
                    <th style="padding:15px; text-align:center; color: #666;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $row): ?>
                <tr style="border-bottom: 1px solid #f9f9f9;">
                    <td style="padding:12px 15px;">
                        <img src="../public/img/<?= $row['imagem'] ?>" onerror="this.src='../public/img/padrao.jpg'">
                    </td>
                    <td class="nome-item" style="padding:15px; font-weight: 600; color: #444;"><?= htmlspecialchars($row['nome']) ?></td>
                    <td style="padding:15px;" class="preco-destaque">R$ <?= number_format($row['preco'], 2, ',', '.') ?></td>
                    <td style="padding:15px; text-align:center;">
                        <a href="produtos_editar.php?id=<?= $row['id'] ?>" class="btn-acao" style="background:#007bff; color:#fff;" title="Editar">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="excluir_produto.php?id=<?= $row['id'] ?>" class="btn-acao" style="background:#c1121f; color:#fff;" onclick="return confirm('Deseja excluir este produto?')" title="Excluir">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script>
$(document).ready(function(){
    $("#inputBusca").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#tabelaProdutos tbody tr").filter(function() {
            $(this).toggle($(this).find(".nome-item").text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>