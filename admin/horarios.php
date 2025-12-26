<?php
/**
 * RR Espetinho - Sistema de Delivery
 * Arquivo: admin/horarios.php
 * Versão: 2.0 (Baseado em Dias da Semana)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$admin_logado = isset($_SESSION['admin_logado']);
session_write_close(); 

if (!$admin_logado) {
    header("Location: login.php");
    exit;
}

require_once '../app/config.php';

$mensagem = "";

// LÓGICA PARA SALVAR OS DADOS POR DIA DA SEMANA
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['atualizar_horarios'])) {
    try {
        foreach ($_POST['horarios'] as $id => $dados) {
            $aberto = isset($dados['aberto']) ? 1 : 0;
            $inicio = $dados['hora_inicio'];
            $fim = $dados['hora_fim'];

            $stmt = $pdo->prepare("UPDATE horarios_funcionamento SET aberto = ?, hora_inicio = ?, hora_fim = ? WHERE id = ?");
            $stmt->execute([$aberto, $inicio, $fim, $id]);
        }
        $mensagem = "<div style='color: #28a745; margin-bottom: 20px; font-weight: bold;'>✅ Horários atualizados com sucesso!</div>";
    } catch (Exception $e) {
        $mensagem = "<div style='color: #c1121f; margin-bottom: 20px; font-weight: bold;'>❌ Erro ao salvar: " . $e->getMessage() . "</div>";
    }
}

// BUSCA OS HORÁRIOS NO BANCO
$stmt = $pdo->query("SELECT * FROM horarios_funcionamento ORDER BY id ASC");
$horarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

$titulo_pagina = "Configurar Horários";
include 'includes/header.php';
?>

<div style="background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); max-width: 800px; margin: 0 auto;">
    <h2 style="margin-bottom: 25px; text-align: center;"><i class="fas fa-calendar-alt text-danger"></i> Horário de Funcionamento Semanal</h2>
    
    <?php echo $mensagem; ?>

    <form method="POST">
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                        <th style="padding: 12px; text-align: left;">Dia</th>
                        <th style="padding: 12px; text-align: center;">Status</th>
                        <th style="padding: 12px; text-align: center;">Abertura</th>
                        <th style="padding: 12px; text-align: center;">Fechamento</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($horarios as $h): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px; font-weight: bold;"><?= $h['dia_semana'] ?></td>
                        <td style="padding: 12px; text-align: center;">
                            <label class="switch">
                                <input type="checkbox" name="horarios[<?= $h['id'] ?>][aberto]" <?= $h['aberto'] ? 'checked' : '' ?>>
                                <span class="slider round"></span>
                            </label>
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            <input type="time" name="horarios[<?= $h['id'] ?>][hora_inicio]" value="<?= substr($h['hora_inicio'], 0, 5) ?>" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
                        </td>
                        <td style="padding: 12px; text-align: center;">
                            <input type="time" name="horarios[<?= $h['id'] ?>][hora_fim]" value="<?= substr($h['hora_fim'], 0, 5) ?>" style="padding: 5px; border-radius: 4px; border: 1px solid #ccc;">
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <button type="submit" name="atualizar_horarios" style="background: #c1121f; color: #fff; border: none; padding: 15px; border-radius: 5px; font-weight: bold; cursor: pointer; width: 100%; font-size: 16px;">
            <i class="fas fa-save"></i> SALVAR CONFIGURAÇÃO SEMANAL
        </button>
    </form>
</div>

<style>
/* Estilo para o Switch (Botão liga/desliga) */
.switch { position: relative; display: inline-block; width: 45px; height: 22px; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
.slider:before { position: absolute; content: ""; height: 16px; width: 16px; left: 4px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; }
input:checked + .slider { background-color: #28a745; }
input:checked + .slider:before { transform: translateX(23px); }
</style>

<?php include 'includes/footer.php'; ?>