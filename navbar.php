<header data-bs-theme="dark">
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">L2GL APP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <?php
                // charger les produits pour le menu déroulant (si la base de données est disponible)
                try {
                    require_once __DIR__ . '/database/product_db.php';
                    $products = getLatestProducts(5);
                } catch (Exception $e) {
                    $products = [];
                }

                ?>
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item"><a class="nav-link  <?php echo $index ? 'active' : '' ?>" href="/index.php"  > Accueil</a></li>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link <?php echo $login ? 'active' : '' ?>" href="/views/auth/login.php"  > Connexion</a></li>
                    <li class="nav-item"><a class="nav-link <?php echo $register ? 'active' : '' ?>" href="/views/auth/register.php"  > Inscription</a></li>
                    <?php endif; ?>

                    <!-- Produits dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="productsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Produits
                        </a>
                        <div class="dropdown-menu dropdown-menu-end p-3" aria-labelledby="productsDropdown" style="min-width:320px;">
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $p): ?>
                                    <div class="d-flex align-items-center mb-2">
                                        <?php $img = $p['image_path'] ? $p['image_path'] : 'https://via.placeholder.com/64'; ?>
                                        <img src="<?= htmlspecialchars($img) ?>" alt="img" class="rounded me-2" style="width:64px;height:64px;object-fit:cover;">
                                        <div class="flex-grow-1">
                                            <div class="fw-bold"><?= htmlspecialchars($p['libelle']) ?></div>
                                            <div class="text-muted">Prix: <?= number_format($p['prix'], 2, ',', ' ') ?> €</div>
                                        </div>
                                        <div class="ms-2">
                                            <a class="btn btn-sm btn-outline-primary" href="/home/views/product_detail.php?id=<?= (int)$p['id'] ?>">Voir plus</a>
                                        </div>
                                    </div>
                                    <div class="dropdown-divider"></div>
                                <?php endforeach; ?>
                                <a class="btn btn-sm btn-primary w-100" href="/home/views/products_list.php">Voir tous les produits</a>
                            <?php else: ?>
                                <div class="text-muted">Aucun produit disponible</div>
                            <?php endif; ?>
                        </div>
                    </li>
                </ul>
                <?php if (isset($_SESSION['user_id'])): ?>
                <div class="d-flex">
                    <a href="/home/views/add_product.php" class="btn btn-success me-2">+ Nouveau produit</a>
                    <form class="d-flex" action="/actions/auth/logout_action.php">
                        <button  class="btn btn-outline-danger" type="submit">Deconnexion</button>
                    </form>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>