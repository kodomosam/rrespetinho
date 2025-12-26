<?php
require_once 'app/config.php';
date_default_timezone_set('America/Sao_Paulo');

$dias_map = ['Monday'=>'Segunda','Tuesday'=>'Terça','Wednesday'=>'Quarta','Thursday'=>'Quinta','Friday'=>'Sexta','Saturday'=>'Sábado','Sunday'=>'Domingo'];
$dia_hoje = $dias_map[date('l')];

// Busca horário de hoje para exibir na tela
$stmt = $pdo->prepare("SELECT * FROM horarios_funcionamento WHERE dia_semana = ?");
$stmt->execute([$dia_hoje]);
$h = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja Fechada - RR Espetinho</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f8f9fa; display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; max-width: 400px; }
        .icon { font-size: 50px; color: #c1121f; margin-bottom: 20px; }
        h1 { font-size: 24px; color: #333; }
        .status { background: #fff5f5; color: #c1121f; padding: 15px; border-radius: 10px; margin: 20px 0; font-weight: bold; border: 1px solid #ffebeb; }
        .btn-voltar { display: inline-block; margin-top: 10px; color: #666; text-decoration: none; font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><i class="fas fa-clock"></i></div>
        <h1>Loja Fechada</h1>
        <p>No momento não estamos aceitando pedidos online.</p>
        
        <div class="status">
            <?php if($h && $h['aberto']): ?>
                Hoje (<?= $dia_hoje ?>): das <?= substr($h['hora_inicio'],0,5) ?> às <?= substr($h['hora_fim'],0,5) ?>
            <?php else: ?>
                Hoje (<?= $dia_hoje ?>): Não abrimos.
            <?php endif; ?>
        </div>
        
        <p>Aguardamos seu pedido em breve!</p>
        <a href="index.php" class="btn-voltar"><i class="fas fa-sync"></i> Tentar novamente</a>
    </div>
</body>
</html>