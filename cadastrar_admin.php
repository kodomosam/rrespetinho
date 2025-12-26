<?php
// Ajuste o caminho se sua pasta app estiver em outro local
require_once 'app/config.php'; 

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    // Converte a senha para MD5 antes de inserir no banco
    $senha = md5($_POST['senha']); 

    try {
        // Verifica se o e-mail já existe para não duplicar
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->execute([$email]);
        
        if ($check->rowCount() > 0) {
            $mensagem = "<div class='erro'>Este e-mail já está cadastrado!</div>";
        } else {
            // Insere o novo administrador apenas com email e senha
            $sql = "INSERT INTO usuarios (email, senha) VALUES (:email, :senha)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':senha', $senha);
            
            if ($stmt->execute()) {
                $mensagem = "<div class='sucesso'>Administrador cadastrado com sucesso! <br><a href='admin/login.php'>Ir para o Login</a></div>";
            }
        }
    } catch (PDOException $e) {
        $mensagem = "<div class='erro'>Erro ao cadastrar: " . $e->getMessage() . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - RR Espetinho</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 100%; max-width: 350px; }
        h2 { color: #c1121f; text-align: center; margin-bottom: 20px; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-size: 16px; }
        .btn { width: 100%; background: #28a745; color: white; border: none; padding: 12px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 16px; margin-top: 10px; }
        .btn:hover { background: #218838; }
        .erro { color: #721c24; background: #f8d7da; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: center; border: 1px solid #f5c6cb; }
        .sucesso { color: #155724; background: #d4edda; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 14px; text-align: center; border: 1px solid #c3e6cb; }
        a { color: #c1121f; text-decoration: none; font-weight: bold; }
        p { text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Novo Admin</h2>
        
        <?php echo $mensagem; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="E-mail do Administrador" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit" class="btn">Cadastrar Agora</button>
        </form>

        <p><a href="admin/login.php">Voltar para o Login</a></p>
    </div>
</body>
</html>