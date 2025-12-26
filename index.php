<?php
// v6.0 - RR Espetinho - Slider Filtrado por Categorias Específicas
header('Content-Type: text/html; charset=utf-8');
session_start();
require_once 'app/config.php';

// 1. Busca Produtos Aleatórios APENAS de 'espetos' e 'sobremesas' para o Slider
$slides = [];
try {
    // Usamos a cláusula WHERE IN para filtrar as categorias solicitadas
    $stmtSlider = $pdo->query("SELECT nome, imagem FROM produtos 
                               WHERE categoria IN ('espetos', 'sobremesas') 
                               ORDER BY RAND() LIMIT 8");
    $slides = $stmtSlider->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) { 
    // Silencia erro para manter a página estável
}

// 2. Busca e Agrupa Todos os Produtos por Categoria (Mantendo v5.3)
$agrupados = [];
try {
    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY nome ASC");
    $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($todos as $prod) {
        $cat_banco = strtolower(trim($prod['categoria']));
        $agrupados[$cat_banco][] = $prod;
    }
} catch (Exception $e) { }

// 3. Mapeamento de Categorias
$categorias_vitrine = [
    'espetos'        => ['n' => 'Espetos na Brasa', 'i' => '🔥'],
    'lanches'        => ['n' => 'Nossos Lanches', 'i' => '🍔'],
    'porcoes'        => ['n' => 'Porções Generosas', 'i' => '🍟'],
    'bebidas'        => ['n' => 'Bebidas', 'i' => '🥤'],
    'alcoólicos'     => ['n' => 'Alcoólicos', 'i' => '🍺'],
    'não-alcoólicos' => ['n' => 'Não Alcoólicos', 'i' => '🧃'],
    'sobremesas'     => ['n' => 'Sobremesas', 'i' => '🍦'],
    'bazar'          => ['n' => 'Bazar', 'i' => '🎁']
];

include 'includes/header.php'; 
?>

<div class="status-loja container" style="background:#28a745; color:#fff; text-align:center; padding:10px; font-weight:bold; margin-top:10px; border-radius:8px; font-size:12px; text-transform:uppercase;">
    <i class="fas fa-clock"></i> ABERTO HOJE ATÉ ÀS 00:30
</div>

<?php if (!empty($slides)): ?>
<section class="slider-container container" style="margin-top:20px; overflow:hidden; border-radius:12px; height:350px; position:relative; background:#111;">
    <div class="slider" style="display:flex; height:100%;">
        <?php foreach ($slides as $idx => $s): ?>
            <div class="slide" style="min-width:100%; height:100%; position:relative; display: <?= $idx === 0 ? 'block' : 'none' ?>;">
                <img src="public/img/<?= $s['imagem'] ?>" 
                     alt="<?= htmlspecialchars($s['nome'], ENT_QUOTES, 'UTF-8') ?>"
                     style="width:100%; height:100%; object-fit:cover; opacity:0.8;"
                     onerror="this.src='public/img/placeholder.jpg'">
                
                <div class="slide-caption" style="position:absolute; bottom:30px; left:30px; color:#fff; text-shadow:2px 2px 4px #000; z-index:10;">
                    <h2 style="font-size:2rem; margin:0;"><?= htmlspecialchars($s['nome'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <p style="background:rgba(193, 18, 31, 0.8); display:inline-block; padding:5px 15px; border-radius:5px; margin-top:10px; font-weight:bold;">Peça agora!</p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<main class="container">
    <?php foreach ($categorias_vitrine as $slug => $info): ?>
        <section id="<?= $slug ?>" class="sessao-categoria" style="padding-top:110px; margin-top:-60px;">
            <h2 class="titulo-sessao" style="margin:30px 0 20px; display:flex; align-items:center; gap:10px;">
                <span style="color:#c1121f; font-weight:bold;">|</span> <?= $info['i'] . " " . $info['n'] ?>
            </h2>
            
            <?php if (isset($agrupados[$slug])): ?>
                <div class="grid-produtos" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:20px;">
                    <?php foreach ($agrupados[$slug] as $p): ?>
                        <div class="produto-card" style="background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.08); text-align:center;">
                            <div class="img-container" style="height:180px;">
                                <img src="public/img/<?= $p['imagem'] ?>" style="width:100%; height:100%; object-fit:cover;" onerror="this.src='public/img/placeholder.jpg'">
                            </div>
                            <div class="produto-info" style="padding:15px;">
                                <h3 style="font-size:1rem; margin-bottom:5px;"><?= htmlspecialchars($p['nome'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <p style="font-size:0.8rem; color:#777; height:32px; overflow:hidden;"><?= htmlspecialchars($p['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>
                                <span class="preco" style="display:block; margin:10px 0; font-weight:bold; color:#c1121f; font-size:1.2rem;">R$ <?= number_format($p['preco'], 2, ',', '.') ?></span>
                                <a href="carrinho-acao.php?add=<?= $p['id'] ?>" class="btn-add" style="background:#c1121f; color:#fff; text-decoration:none; padding:10px; border-radius:8px; display:block; font-weight:bold;">ADICIONAR</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="background:#fff; padding:20px; border-radius:12px; text-align:center; color:#777; border:1px dashed #ccc;">
                    <p><i class="fas fa-info-circle"></i> Em breve novidades em <?= $info['n'] ?>!</p>
                </div>
            <?php endif; ?>
        </section>
    <?php endforeach; ?>
</main>

<?php include 'includes/footer.php'; ?>