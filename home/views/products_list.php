<?php
$pageTitle = "Liste des produits";
include '../../header.php';
require_once '../../database/product_db.php';
include '../../navbar.php';
?>

<main class="container mt-5 pt-5">
    <h1>Produits</h1>
    
    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="alert alert-success">Opération réalisée avec succès.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>
    
    <div class="row mt-4">
        <?php
        $products = getAllProducts();
        if (!empty($products)):
            foreach ($products as $product):
        ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php $img = $product['image_path'] ? $product['image_path'] : 'https://via.placeholder.com/200x150'; ?>
                    <img src="<?= htmlspecialchars($img) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['libelle']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($product['libelle']) ?></h5>
                        <p class="card-text">
                            <strong>Prix:</strong> <?= number_format($product['prix'], 2, ',', ' ') ?> €<br>
                            <strong>Quantité:</strong> <?= (int)$product['quantite'] ?>
                        </p>
                        <p class="card-text text-muted"><?= htmlspecialchars(substr($product['description'], 0, 50)) ?>...</p>
                        <a href="/home/views/product_detail.php?id=<?= (int)$product['id'] ?>" class="btn btn-primary mt-auto">Voir détails</a>
                    </div>
                </div>
            </div>
        <?php
            endforeach;
        else:
        ?>
            <div class="alert alert-info">Aucun produit disponible pour le moment.</div>
        <?php endif; ?>
    </div>
</main>

<?php include '../../footer.php'; ?>