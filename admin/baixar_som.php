<?php
// Cria a pasta se não existir
$diretorio = "../public/audio/";
if (!is_dir($diretorio)) {
    mkdir($diretorio, 0755, true);
}

// URL de um som de notificação curto e limpo (exemplo de biblioteca gratuita)
$url_som = "https://www.soundjay.com/buttons/beep-07a.mp3";
$caminho_destino = $diretorio . "alerta.mp3";

// Baixa o arquivo
$conteudo = file_get_contents($url_som);
if ($conteudo !== false) {
    file_put_contents($caminho_destino, $conteudo);
    echo "Sucesso! O arquivo alerta.mp3 foi salvo em public/audio/.";
} else {
    echo "Erro ao baixar o som. Verifique se o seu servidor permite file_get_contents.";
}
?>