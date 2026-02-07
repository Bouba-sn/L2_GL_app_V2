<?php
require_once __DIR__ . '/..//database/db_connection.php';
require_once __DIR__ . '/..//database/product_db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /home/views/products_list.php');
    exit;
}

$id = $_POST['id'] ?? null;
if (!$id || !is_numeric($id)) {
    header('Location: /home/views/products_list.php?error=' . urlencode('Identifiant invalide.'));
    exit;
}

$ok = deleteProduct((int)$id);
if ($ok) {
    header('Location: /home/views/products_list.php?success=1');
    exit;
} else {
    header('Location: /home/views/products_list.php?error=' . urlencode('Erreur lors de la suppression.'));
    exit;
}
?>