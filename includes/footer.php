<?php // v5.4 - RR Espetinho - Restauração de Formatação do Rodapé ?>
</main>

<footer class="footer-site">
    <div class="container footer-grid">
        <div class="footer-col">
            <h3 style="color:#c1121f;">RR Espetinho</h3>
            <p>Sabor artesanal e tradição em cada lanche. Utilizamos apenas ingredientes selecionados.</p>
        </div>
        <div class="footer-col">
            <h4 style="color:#c1121f;">Menu</h4>
            <ul>
                <li><a href="index.php#lanches">Lanches</a></li>
                <li><a href="index.php#bebidas">Bebidas</a></li>
                <li><a href="index.php#sobremesas">Sobremesas</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4 style="color:#c1121f;">Atendimento</h4>
            <p><i class="fab fa-whatsapp"></i> (11) 95149-1707</p>
            <p><i class="far fa-clock"></i> Terça a Domingo: 18h às 23h</p>
        </div>
    </div>
    <div class="footer-copy">
        <p>&copy; <?php echo date('Y'); ?> RR Espetinho Delivery - Todos os direitos reservados.</p>
    </div>
</footer>

<?php
// Lógica para contar itens do carrinho (usando a chave 'qtd' conforme v5.3)
$total_itens = 0;
if (isset($_SESSION['carrinho']) && is_array($_SESSION['carrinho'])) {
    foreach ($_SESSION['carrinho'] as $item) {
        $total_itens += (isset($item['qtd']) ? $item['qtd'] : 0);
    }
}
?>

<div class="container-flutuante">
    <a href="index.php#lanches" class="btn-flutuante btn-pizzas" title="Lanches">
        <i class="fa fa-hamburger"></i>
    </a>

    <a href="index.php#bebidas" class="btn-flutuante btn-bebidas" title="Bebidas">
        <i class="fa fa-beer"></i>
    </a>

    <a href="index.php#sobremesas" class="btn-flutuante btn-sobremesas" title="Sobremesas">
        <i class="fa fa-ice-cream"></i>
    </a>

    <a href="carrinho.php" class="btn-flutuante btn-carrinho-principal" title="Finalizar Pedido">
        <i class="fa fa-shopping-basket"></i>
        <?php if ($total_itens > 0): ?>
            <span class="badge-carrinho"><?php echo $total_itens; ?></span>
        <?php endif; ?>
    </a>
</div>

<style>
/* --- RESTAURAÇÃO DO CSS ORIGINAL DO FOOTER --- */
.footer-site {
    background-color: #111;
    color: #fff;
    padding: 40px 0 20px;
    margin-top: 50px;
}

.footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    width: 92%;
    max-width: 1200px;
    margin: 0 auto;
    padding-bottom: 30px;
}

.footer-col h3, .footer-col h4 {
    margin-bottom: 20px;
    text-transform: uppercase;
    font-size: 1.1rem;
}

.footer-col ul {
    list-style: none;
    padding: 0;
}

.footer-col ul li {
    margin-bottom: 10px;
}

.footer-col ul li a {
    color: #ccc;
    text-decoration: none;
    transition: 0.3s;
}

.footer-col ul li a:hover {
    color: #c1121f;
}

.footer-copy {
    text-align: center;
    border-top: 1px solid #333;
    padding-top: 20px;
    font-size: 0.9rem;
    color: #888;
}

/* --- BOTÕES FLUTUANTES --- */
.container-flutuante {
    position: fixed;
    bottom: 20px;
    right: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    z-index: 9999;
}

.btn-flutuante {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #FFF !important;
    text-decoration: none;
    font-size: 20px;
    margin-bottom: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.3);
    transition: 0.3s;
}

.btn-pizzas { background-color: #e67e22; }
.btn-bebidas { background-color: #2980b9; }
.btn-sobremesas { background-color: #9b59b6; }

.btn-carrinho-principal {
    width: 65px;
    height: 65px;
    background-color: #c1121f;
    font-size: 26px;
    margin-bottom: 0;
    position: relative;
}

.btn-flutuante:hover {
    transform: scale(1.1);
}

.badge-carrinho {
    position: absolute;
    top: 0;
    right: 0;
    background-color: #ffcc00;
    color: #000;
    font-size: 12px;
    font-weight: bold;
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #c1121f;
}

/* Scroll Suave */
html { scroll-behavior: smooth; }
</style>

<script>
    // Lógica do Slider Automático (Index)
    let currentIdx = 0;
    const sliderWrap = document.querySelector('.slider');
    const allSlides = document.querySelectorAll('.slide');
    if(sliderWrap && allSlides.length > 1) {
        setInterval(() => {
            allSlides[currentIdx].style.display = 'none';
            currentIdx = (currentIdx + 1) % allSlides.length;
            allSlides[currentIdx].style.display = 'block';
        }, 5000);
    }
</script>
</body>
</html>