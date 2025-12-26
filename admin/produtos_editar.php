<?php
session_start();
require_once '../app/config.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: produtos.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $preco = str_replace(',', '.', $_POST['preco']);
    $categoria = $_POST['categoria'];
    $descricao = $_POST['descricao'];
    $imagem = $p['imagem'];

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $novo_nome = time() . "_" . basename($_FILES['imagem']['name']);
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../public/img/" . $novo_nome);
        $imagem = $novo_nome;
    }

    $stmt = $pdo->prepare("UPDATE produtos SET nome=?, preco=?, categoria=?, descricao=?, imagem=? WHERE id=?");
    $stmt->execute([$nome, $preco, $categoria, $descricao, $imagem, $id]);
    header("Location: produtos.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Item - RR ADMIN</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; display: flex; flex-direction: column; align-items: center; }
        .admin-header { background: #c1121f; color: white; width: 100%; padding: 15px 0; text-align: center; margin-bottom: 30px; }
        .card-form { background: #fff; width: 90%; max-width: 500px; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        h2 { color: #c1121f; text-align: center; margin-top: 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #444; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .current-img { display: block; margin: 10px auto; max-width: 120px; border-radius: 8px; border: 1px solid #eee; }
        .btn-submit { background: #28a745; color: white; border: none; width: 100%; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
    </style>
</head>
<body>

<div class="admin-header">
    <strong>RR Espetinho ADMIN</strong>
</div>

<div class="card-form">
    <h2><i class="fas fa-edit"></i> Editar Produto</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nome do Produto:</label>
            <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($p['nome']) ?>" required>
        </div>

        <div class="form-group">
            <label>Preço (R$):</label>
            <input type="text" name="preco" class="form-control" value="<?= number_format($p['preco'], 2, ',', '.') ?>" required>
        </div>

        <div class="form-group">
            <label>Categoria:</label>
            <select name="categoria" class="form-control" required>
                <?php
                $cats = ['lanches', 'bebidas', 'sobremesas', 'espetos', 'alcoólicos', 'nãoalcoólicos', 'porções', 'bazar'];
                foreach ($cats as $cat) {
                    $selected = ($p['categoria'] == $cat) ? 'selected' : '';
                    echo "<option value=\"$cat\" $selected>" . ucfirst($cat) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Descrição:</label>
            <textarea name="descricao" class="form-control" rows="3"><?= htmlspecialchars($p['descricao']) ?></textarea>
        </div>

        <div class="form-group">
            <label>Imagem Atual:</label>
            <img src="../public/img/<?= $p['imagem'] ?>" class="current-img" onerror="this.src='../public/img/padrao.jpg'">
            <label style="font-weight: normal; font-size: 0.8rem; color: #666; margin-top: 10px;">Alterar Imagem (deixe em branco para manter):</label>
            <input type="file" name="imagem" class="form-control">
        </div>

        <button type="submit" class="btn-submit">SALVAR ALTERAÇÕES</button>
        <a href="produtos.php" class="btn-cancel">Cancelar e Voltar</a>
    </form>
</div>

</body>
</html>