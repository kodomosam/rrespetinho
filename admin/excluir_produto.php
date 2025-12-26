<?php
session_start();
require_once '../app/config.php';

// Segurança: verifica se o administrador está logado
if (!isset($_SESSION['admin_logado'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    try {
        // 1. Busca os dados do produto para saber o nome da imagem
        $stmt = $pdo->prepare("SELECT imagem FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
        $produto = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($produto) {
            // 2. Se a imagem não for a padrão, remove o arquivo físico da pasta
            if ($produto['imagem'] != 'padrao.jpg' && !empty($produto['imagem'])) {
                $caminho_foto = "../public/img/" . $produto['imagem'];
                if (file_exists($caminho_foto)) {
                    unlink($caminho_foto);
                }
            }

            // 3. Deleta o registro do banco de dados
            $delete = $pdo->prepare("DELETE FROM produtos WHERE id = ?");
            $delete->execute([$id]);
        }
    } catch (PDOException $e) {
        // Opcional: registrar erro em log
    }
}

// Redireciona de volta para a lista de produtos
header("Location: produtos.php");
exit;