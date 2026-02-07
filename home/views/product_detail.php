<?php
$pageTitle = "Détails du produit";
include '../../header.php';
require_once '../../database/product_db.php';
include '../../navbar.php';
?>

<main class="container mt-5 pt-5">
    <?php
    if (isset($_GET['success']) && $_GET['success'] == '1') {
        echo '<div class="alert alert-success">Produit mis à jour avec succès.</div>';
    }
    
    $id = $_GET['id'] ?? null;
    if (!$id || !is_numeric($id)) {
        echo '<div class="alert alert-danger">Identifiant de produit invalide.</div>';
        include '../../footer.php';
        exit;
    }

    $product = getProductById((int)$id);
    if (!$product) {
        echo '<div class="alert alert-warning">Produit non trouvé.</div>';
        echo '<a href="/home/views/products_list.php" class="btn btn-secondary">Retour aux produits</a>';
        include '../../footer.php';
        exit;
    }
    ?>

    <h1>Détails du produit</h1>

    <div class="card mt-3">
        <div class="row g-0">
            <div class="col-md-3 d-flex align-items-center justify-content-center p-3">
                <?php $img = $product['image_path'] ? $product['image_path'] : 'https://via.placeholder.com/200'; ?>
                <img src="<?= htmlspecialchars($img) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($product['libelle']) ?>">
            </div>
            <div class="col-md-9">
                <div class="card-body">
                    <h2 class="card-title"><?= htmlspecialchars($product['libelle']) ?></h2>
                    <p class="card-text"><strong>Prix:</strong> <?= number_format($product['prix'], 2, ',', ' ') ?> FCFA</p>
                    <p class="card-text"><strong>Quantité:</strong> <?= (int)$product['quantite'] ?></p>
                    <p class="card-text"><strong>Description:</strong><br><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                    <a href="/home/views/products_list.php" class="btn btn-secondary">Retour aux produits</a>
                       <a href="/home/views/add_product.php?edit=<?= (int)$product['id'] ?>" class="btn btn-warning">Modifier</a>
                       <form method="post" action="/actions/delete_product_action.php" style="display:inline;">
                           <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                           <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">Supprimer</button>
                       </form>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../../footer.php'; ?>