<?php
/**
 * RR Espetinho - Sistema de Delivery
 * Arquivo: admin/includes/header.php
 * Versão: 1.10
 * Alteração: Adicionado menu "Ajustes" com sub-item "Horários" após "Relatórios"
 */
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina ?? 'Admin - RR Espetinho'; ?></title>
    
    <link rel="stylesheet" href="../public/css/style.css?v=3.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .admin-header { background: #c1121f; color: #fff; padding: 15px 0; position: sticky; top: 0; z-index: 1000; width: 100%; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .admin-nav ul { list-style: none; display: flex; gap: 20px; margin: 0; padding: 0; }
        .admin-nav a { color: #fff; text-decoration: none; font-weight: 500; }
        
        .dropdown { position: relative; }
        .dropdown-content { 
            display: none; 
            position: absolute; 
            background: #fff; 
            min-width: 200px; 
            box-shadow: 0 8px 16px rgba(0,0,0,0.2); 
            border-radius: 4px; 
            top: 100%; 
            right: 0; 
            z-index: 1001;
        }
        .dropdown-content a { color: #333 !important; padding: 12px 16px; display: block; border-bottom: 1px solid #eee; font-size: 0.9rem; }
        .dropdown-content a:hover { background-color: #f8f9fa; color: #c1121f !important; }
        
        .dropdown:hover .dropdown-content { display: block; }
        
        /* Ajuste para ícones do FontAwesome nos menus */
        .dropdown i { margin-left: 5px; font-size: 0.8rem; }
    </style>
</head>
<body>
<header class="admin-header">
    <div class="header-flex">
        <a href="index.php" style="color:#fff; text-decoration:none; font-weight:bold; font-size:1.3rem;">RR Espetinho ADMIN</a>
        <nav class="admin-nav">
            <ul>
                <li class="dropdown">
                    <a href="javascript:void(0)">Pedidos <i class="fas fa-caret-down"></i></a>
                    <div class="dropdown-content">
                        <a href="index.php"><i class="fas fa-list-ul mr-2"></i> Recentes</a>
                        <a href="pedidos_finalizados.php"><i class="fas fa-check-double mr-2"></i> Finalizados</a>
                        <a href="buscar_pedido.php"><i class="fas fa-search mr-2"></i> Buscar por ID</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="javascript:void(0)">Produtos <i class="fas fa-caret-down"></i></a>
                    <div class="dropdown-content">
                        <a href="produtos.php"><i class="fas fa-boxes mr-2"></i> Gerenciar</a>
                        <a href="buscar_produto.php"><i class="fas fa-search mr-2"></i> Buscar por ID</a>
                        <a href="produtos_novo.php"><i class="fas fa-plus mr-2"></i> Novo Produto</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="javascript:void(0)">Relatórios <i class="fas fa-caret-down"></i></a>
                    <div class="dropdown-content">
                        <a href="relatorio_dia.php"><i class="fas fa-calendar-day mr-2"></i> Diário</a>
                        <a href="relatorio_semanal.php"><i class="fas fa-calendar-week mr-2"></i> Semanal</a>
                        <a href="relatorio_mensal.php"><i class="fas fa-calendar-alt mr-2"></i> Mensal</a>
                        <a href="relatorio_anual.php"><i class="fas fa-chart-line mr-2"></i> Anual</a>
                    </div>
                </li>

                <li class="dropdown">
                    <a href="javascript:void(0)">Ajustes <i class="fas fa-caret-down"></i></a>
                    <div class="dropdown-content">
                        <a href="horarios.php"><i class="fas fa-clock mr-2"></i> Horários</a>
                    </div>
                </li>

                <li><a href="logout.php" style="color: #ffc107; font-weight: bold;"><i class="fas fa-sign-out-alt"></i> Sair</a></li>
            </ul>
        </nav>
    </div>
</header>
<main class="container" style="padding: 30px 20px; max-width: 1200px; margin: 0 auto;">