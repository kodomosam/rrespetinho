<?php
require_once 'app/config.php';
date_default_timezone_set('America/Sao_Paulo');

$dias_map = [
    'Monday' => 'Segunda', 'Tuesday' => 'Terça', 'Wednesday' => 'Quarta', 
    'Thursday' => 'Quinta', 'Friday' => 'Sexta', 'Saturday' => 'Sábado', 'Sunday' => 'Domingo'
];

$dia_hoje = $dias_map[date('l')];
$agora = date('H:i:s');
$aberto = false;

// Buscamos o horário independente do status para debug se necessário
$stmt = $pdo->prepare("SELECT * FROM horarios_funcionamento WHERE dia_semana = ? LIMIT 1");
$stmt->execute([$dia_hoje]);
$config = $stmt->fetch(PDO::FETCH_ASSOC);

if ($config && $config['aberto'] == 1) {
    $inicio = $config['hora_inicio'];
    $fim = $config['hora_fim'];

    if ($inicio < $fim) {
        if ($agora >= $inicio && $agora <= $fim) $aberto = true;
    } else {
        // Caso de virada de noite (Ex: 18:00 às 03:00)
        if ($agora >= $inicio || $agora <= $fim) $aberto = true;
    }
}

header('Content-Type: application/json');
echo json_encode([
    'status' => ($aberto ? 'aberto' : 'fechado'),
    'agora' => $agora,
    'dia' => $dia_hoje
]);