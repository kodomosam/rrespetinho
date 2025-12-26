<?php
session_start();
require_once 'app/config.php';

if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    try {
        $stmt = $pdo->prepare("SELECT id, nome, preco, categoria FROM produtos WHERE id = ?");
        $stmt->execute([$id]);
        $produto = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($produto) {
            if (!isset($_SESSION['carrinho'])) $_SESSION['carrinho'] = [];
            if (isset($_SESSION['carrinho'][$id])) {
                $_SESSION['carrinho'][$id]['qtd']++;
            } else {
                $_SESSION['carrinho'][$id] = ['nome' => $produto['nome'], 'preco' => $produto['preco'], 'qtd' => 1];
            }
            header("Location: index.php#" . $produto['categoria']);
            exit;
        }
    } catch (Exception $e) { header("Location: index.php?erro=1"); exit; }
}
header("Location: index.php");
exit;