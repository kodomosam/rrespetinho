<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="public/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
        header { position: sticky; top: 0; z-index: 2000; background: #c1121f; padding: 10px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.2); }
        .header-container { display: flex; justify-content: space-between; align-items: center; width: 92%; max-width: 1200px; margin: 0 auto; }
        .logo { color: #fff; text-decoration: none; font-weight: bold; font-size: 1.4rem; }
        .nav-categories { display: flex; background: #fff; padding: 10px 0; position: sticky; top: 52px; z-index: 1900; box-shadow: 0 4px 10px rgba(0,0,0,0.1); justify-content: center; gap: 20px; overflow-x: auto; border-bottom: 1px solid #eee; }
        .category-item { text-align: center; color: #444; text-decoration: none; font-weight: bold; font-size: 0.7rem; text-transform: uppercase; white-space: nowrap; }
        .category-item i { display: block; font-size: 1.1rem; margin-bottom: 3px; color: #c1121f; }
        .meus-pedidos-topo { color: #fff; text-decoration: none; font-size: 0.85rem; background: rgba(0,0,0,0.1); padding: 5px 12px; border-radius: 20px; }
    </style>
</head>
<body>

<header>
    <div class="header-container">
        <a href="index.php" class="logo">RR Espetinho</a>
        <a href="meus-pedidos.php" class="meus-pedidos-topo"><i class="fas fa-list-alt"></i> Meus Pedidos</a>
    </div>
</header>

<nav class="nav-categories">
    <a href="#espetos" class="category-item"><i class="fas fa-fire"></i>ESPETOS</a>
    <a href="#lanches" class="category-item"><i class="fas fa-hamburger"></i>LANCHES</a>
    <a href="#porcoes" class="category-item"><i class="fas fa-utensils"></i>PORÇÕES</a>
    <a href="#bebidas" class="category-item"><i class="fas fa-glass-whiskey"></i>BEBIDAS</a>
    <a href="#alcoólicos" class="category-item"><i class="fas fa-beer"></i>ALCOÓLICOS</a>
    <a href="#não-alcoólicos" class="category-item"><i class="fas fa-tint"></i>NÃO-ALC.</a>
    <a href="#sobremesas" class="category-item"><i class="fas fa-ice-cream"></i>SOBREMESAS</a>
    <a href="#bazar" class="category-item"><i class="fas fa-shopping-bag"></i>BAZAR</a>
</nav>