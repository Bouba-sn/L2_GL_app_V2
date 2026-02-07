<?php
require_once __DIR__ . '/..//database/db_connection.php';
require_once __DIR__ . '/..//database/product_db.php';
if (session_status() === PHP_SESSION_NONE) session_start();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /home/views/add_product.php');
    exit;
}

$libelle = trim($_POST['libelle'] ?? '');
$price = $_POST['price'] ?? '';
$quantity = $_POST['quantity'] ?? '';
$description = trim($_POST['description'] ?? '');
$id = $_POST['id'] ?? null;

$errors = [];
if ($libelle === '') $errors[] = 'Le libellé est requis.';
if ($description === '') $errors[] = 'La description est requise.';
if ($price === '' || !is_numeric($price) || $price <= 0 || $price > 20000000) $errors[] = 'Le prix doit être un nombre positif et ≤ 20000000.';
if ($quantity === '' || !is_numeric($quantity) || (int)$quantity < 5 || (int)$quantity > 100) $errors[] = 'La quantité doit être un entier entre 5 et 100.';
if (strlen($description) > 250) $errors[] = 'La description doit contenir au maximum 250 caractères.';

if (!empty($errors)) {
    $err = urlencode(implode(' ', $errors));
    $redirect = $id ? '/home/views/add_product.php?edit=' . (int)$id . '&error=' . $err : '/home/views/add_product.php?error=' . $err;
    header('Location: ' . $redirect);
    exit;
}

$priceForDb = (float)$price;

if ($id) {
    $ok = updateProduct((int)$id, $libelle, $priceForDb, (int)$quantity, $description, null);
    $successMessage = 'Produit mis à jour avec succès.';
    $redirect = '/home/views/product_detail.php?id=' . (int)$id . '&success=1';
} else {
    $ok = addProduct($libelle, $priceForDb, (int)$quantity, $description, null);
    $successMessage = 'Produit enregistré avec succès.';
    $redirect = '/home/views/add_product.php?success=1';
}

if ($ok) {
    header('Location: ' . $redirect);
    exit;
} else {
    $errorRedirect = $id ? '/home/views/add_product.php?edit=' . (int)$id . '&error=' . urlencode('Erreur lors de la mise à jour.') : '/home/views/add_product.php?error=' . urlencode('Erreur lors de l enregistrement.');
    header('Location: ' . $errorRedirect);
    exit;
}
?>