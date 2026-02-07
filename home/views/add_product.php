<?php
$index = false;
$edit_id = $_GET['edit'] ?? null;
$edit_product = null;
if ($edit_id && is_numeric($edit_id)) {
    require_once '../../database/product_db.php';
    $edit_product = getProductById((int)$edit_id);
}

$pageTitle = $edit_product ? "Modifier le produit - " . htmlspecialchars($edit_product['libelle']) : "Nouveau produit";
include '../../header.php';
require_once '../../database/db_connection.php';
include '../../navbar.php';
?>

<main class="container mt-5 pt-5">
    <h1><?= $edit_product ? "Modifier le produit - " . htmlspecialchars($edit_product['libelle']) : "Nouveau produit" ?></h1>

    <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
        <div class="alert alert-success">Produit enregistré avec succès.</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form id="addProductForm" action="/actions/add_product_action.php" method="post" novalidate>
        <?php if ($edit_product): ?>
            <input type="hidden" name="id" value="<?= (int)$edit_product['id'] ?>">
        <?php endif; ?>
        <div class="mb-3">
            <label for="libelle" class="form-label">Libellé</label>
            <input type="text" class="form-control" id="libelle" name="libelle" required maxlength="150" value="<?= $edit_product ? htmlspecialchars($edit_product['libelle']) : '' ?>">
        </div>
        <div class="mb-3">
            <label for="price" class="form-label">Prix</label>
            <input type="number" class="form-control" id="price" name="price" required min="0.01" max="20000000" step="0.01" value="<?= $edit_product ? (float)$edit_product['prix'] : '' ?>">
        </div>
        <div class="mb-3">
            <label for="quantity" class="form-label">Quantité</label>
            <input type="number" class="form-control" id="quantity" name="quantity" required min="5" max="100" step="1" value="<?= $edit_product ? (int)$edit_product['quantite'] : '' ?>">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required maxlength="250"><?= $edit_product ? htmlspecialchars($edit_product['description']) : '' ?></textarea>
            <div class="form-text"><span id="descCount">0</span>/250</div>
        </div>

        <button type="submit" class="btn btn-primary"><?= $edit_product ? 'Mettre à jour' : 'Enregistrer' ?></button>
        <?php if ($edit_product): ?>
            <a href="/home/views/product_detail.php?id=<?= (int)$edit_product['id'] ?>" class="btn btn-secondary">Annuler</a>
        <?php endif; ?>
    </form>
</main>

<script>
(function() {
    const form = document.getElementById('addProductForm');
    const desc = document.getElementById('description');
    const descCount = document.getElementById('descCount');
    
    descCount.textContent = desc.value.length;
    
    desc.addEventListener('input', () => {
        descCount.textContent = desc.value.length;
    });

    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            form.classList.add('was-validated');
        }
    }, false);
})();
</script>

<?php include '../../footer.php'; ?>