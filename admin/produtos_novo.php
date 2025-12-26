<?php
session_start();
require_once '../app/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $preco = str_replace(',', '.', $_POST['preco']);
    $categoria = $_POST['categoria'];
    $descricao = $_POST['descricao'];
    
    $imagem = "padrao.jpg";
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $novo_nome = time() . "_" . basename($_FILES['imagem']['name']);
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../public/img/" . $novo_nome);
        $imagem = $novo_nome;
    }

    $stmt = $pdo->prepare("INSERT INTO produtos (nome, preco, categoria, descricao, imagem) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $preco, $categoria, $descricao, $imagem]);
    header("Location: produtos.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Novo Item - RR ADMIN</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; margin: 0; display: flex; flex-direction: column; align-items: center; }
        .admin-header { background: #c1121f; color: white; width: 100%; padding: 15px 0; text-align: center; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .card-form { background: #fff; width: 90%; max-width: 500px; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); }
        h2 { color: #c1121f; text-align: center; margin-top: 0; font-size: 1.5rem; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; color: #444; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; font-family: inherit; }
        .btn-submit { background: #28a745; color: white; border: none; width: 100%; padding: 15px; border-radius: 8px; font-weight: bold; cursor: pointer; font-size: 1rem; margin-top: 10px; transition: 0.3s; }
        .btn-submit:hover { background: #218838; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="admin-header">
    <strong>RR Espetinho ADMIN</strong>
</div>

<div class="card-form">
    <h2><i class="fas fa-plus-circle"></i> Cadastrar Novo Item</h2>
    
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nome do Produto:</label>
            <input type="text" name="nome" class="form-control" required placeholder="Ex: X-Salada Especial">
        </div>

        <div class="form-group">
            <label>Preço (R$):</label>
            <input type="text" name="preco" class="form-control" required placeholder="0,00">
        </div>

        <div class="form-group">
            <label>Categoria:</label>
            <select name="categoria" class="form-control" required>
                <option value="">Selecione uma categoria</option>
                <option value="lanches">Lanches</option>
                <option value="bebidas">Bebidas</option>
                <option value="sobremesas">Sobremesas</option>
                <option value="espetos">Espetos</option>
                <option value="alcoólicos">Alcoólicos</option>
                <option value="nãoalcoólicos">Não Alcoólicos</option>
                <option value="porções">Porções</option>
                <option value="bazar">Bazar</option>
            </select>
        </div>

        <div class="form-group">
            <label>Descrição / Ingredientes:</label>
            <textarea name="descricao" class="form-control" rows="3" placeholder="Detalhes do produto..."></textarea>
        </div>

        <div class="form-group">
            <label>Foto do Produto:</label>
            <input type="file" name="imagem" class="form-control">
        </div>

        <button type="submit" class="btn-submit">FINALIZAR CADASTRO</button>
        <a href="produtos.php" class="btn-cancel">Cancelar e Voltar</a>
    </form>
</div>

</body>
</html>