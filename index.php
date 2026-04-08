<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LF STUDIO - Loja de Cosméticos</title>
    <link rel="stylesheet" href="indexEstilo.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>LF<span>STUDIO</span></h1>
                </div>

                <div class="search-bar">
                    <input type="text" id="searchInput" placeholder="Buscar produtos...">
                    <button id="searchBtn">
                <i class="fas fa-search"></i>
                </div>

                <div class="header-icons">
                    <a href="#" class="icon-link"><i class="far fa-heart"></i></a>
                    <a href="#" class="icon-link cart-icon" id="cartIcon">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </a>
                    <a href="#" class="icon-link"><i class="far fa-user"></i></a>
                </div>
            </div>

            <nav class="nav-menu">
                <ul>

                    <li><a href="#" data-category="all">Promoção</a></li>
                    <li><a href="#" data-category="smartphones">Lançamentos</a></li>
                    <li><a href="#" data-category="notebooks">Siáge</a></li>
                    <li><a href="#" data-category="acessorios">Niina Secrets</a></li>
                    <li><a href="#" data-category="tablets">Presentes</a></li>
                    <li><a href="#" data-category="ofertas">Outlet</a></li>
                    <li><a href="#" data-category="ofertas">Perfumaria</a></li>
                    <li><a href="#" data-category="ofertas">Make</a></li>
                    <li><a href="#" data-category="ofertas">Skincare</a></li>
                    <li><a href="#" data-category="ofertas">Corpo e Banho </a></li>
                </ul>
            </nav>
        </div>
    </header>


    <!-- Products Section -->
    <main class="container">
        <div class="section-header">
            <h2></h2>
            <a href="#" class="view-all" id="viewAllBtn">Ver todos <i class="fas fa-arrow-right"></i></a>
        </div>

        <div class="products-grid" id="productsGrid">
            <!-- Produtos serão inseridos via JavaScript -->
        </div>

        <!-- Categorias Section -->
        <div class="section-header">
            <h2>Categorias Populares</h2>
        </div>

        <div class="categories-grid">
            <div class="category-card" data-category="Maquiagem">
                <i class="fa-solid fa-face-grin-stars" style="color: rgb(132, 74, 226);"></i>
                <h3>Maquiagem</h3>
                <p>+50 cosméticos</p>
            </div>
            <div class="category-card" data-category="notebooks">
                <i class="fa-regular fa-face-grin-stars" style="color: rgb(132, 74, 226);"></i>

                <h3>Cabelo</h3>
                <p>+100 cosméticos</p>
            </div>
            <div class="category-card" data-category="acessorios">
                <i class="fa-regular fa-face-laugh-wink" style="color: rgb(132, 74, 226);"></i>
                <h3>Skin care</h3>
                <p>+50 cosméticos</p>
            </div>
            <div class="category-card" data-category="tablet">
            <i class="fa-solid fa-bath" style="color: rgb(132, 74, 226);"></i>
                <h3>Banho</h3>
                <p>+50 cosméticos</p>
            </div>
        </div>
    </main>

    <!-- Newsletter Section -->
    <section class="newsletter">
        <div class="container">
            <h2>Receba Ofertas Exclusivas</h2>
            <p>Cadastre-se e receba promoções especiais e novidades</p>
            <form class="newsletter-form" id="newsletterForm">
                <input type="email" placeholder="Seu melhor e-mail" required>
                <button type="submit">Cadastrar</button>
            </form>
        </div>
    </section>

    <!-- Modal do Carrinho -->
    <div id="cartModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-shopping-cart"></i> Meu Carrinho</h2>
                <span class="close">&times;</span>
            </div>
            <div class="modal-body">
                <div id="cartItems">
                    <!-- Itens do carrinho serão inseridos aqui -->
                </div>
                <div id="cartEmpty" class="cart-empty">
                    <i class="fas fa-shopping-basket"></i>
                    <p>Seu carrinho está vazio</p>
                    <button class="btn-primary" id="continueShoppingBtn">Continuar Comprando</button>
                </div>
            </div>
            <div class="modal-footer" id="cartFooter" style="display: none;">
                <div class="cart-summary">
                    <div class="cart-total">
                        <span>Total:</span>
                        <span id="cartTotal">R$ 0,00</span>
                    </div>
                    <button class="btn-checkout" id="checkoutBtn">Finalizar Compra</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast de notificação -->
    <div id="toast" class="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage">Produto adicionado ao carrinho!</span>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h4>Sobre a LF STUDIO</h4>
                    <p>Loja de Cométicos com os melhores produtos e preço.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>

                    </div>
                </div>

                <div class="footer-section">
                    <h4>Institucional</h4>
                    <ul>
                        <li><a href="#">Sobre Nós</a></li>
                        <li><a href="#">Trabalhe Conosco</a></li>
                        <li><a href="#">Política de Privacidade</a></li>
                        <li><a href="#">Termos de Uso</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Atendimento</h4>
                    <ul>
                        <li><a href="#">Central de Ajuda</a></li>
                        <li><a href="#">Fale Conosco</a></li>
                        <li><a href="#">Trocas e Devoluções</a></li>
                        <li><a href="#">Formas de Pagamento</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Formas de Pagamento</h4>
                    <div class="payment-methods">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-Pix"></i>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2024 LF STUDIO - Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
