<?php
require_once __DIR__ . '/db_connection.php';

function addProduct($libelle, $price, $quantity, $description, $image_path = null) {
    global $pdo;
    $sql = "INSERT INTO products (libelle, prix, quantite, description, image_path) VALUES (:libelle, :prix, :quantite, :description, :image_path)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':libelle', $libelle);
    $stmt->bindParam(':prix', $price);
    $stmt->bindParam(':quantite', $quantity, PDO::PARAM_INT);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':image_path', $image_path);
    return $stmt->execute();
}

function getLatestProducts($limit = 5) {
    global $pdo;
    $sql = "SELECT id, libelle, prix, quantite, description, image_path FROM products ORDER BY created_at DESC LIMIT :limit";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function getProductById($id) {
    global $pdo;
    $sql = "SELECT id, libelle, prix, quantite, description, image_path FROM products WHERE id = :id LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

function getAllProducts() {
    global $pdo;
    $sql = "SELECT id, libelle, prix, quantite, description, image_path FROM products ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

function updateProduct($id, $libelle, $price, $quantity, $description, $image_path = null) {
    global $pdo;
    $sql = "UPDATE products SET libelle = :libelle, prix = :prix, quantite = :quantite, description = :description, image_path = :image_path WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->bindParam(':libelle', $libelle);
    $stmt->bindParam(':prix', $price);
    $stmt->bindParam(':quantite', $quantity, PDO::PARAM_INT);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':image_path', $image_path);
    return $stmt->execute();
}

function deleteProduct($id) {
    global $pdo;
    $sql = "DELETE FROM products WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    return $stmt->execute();
}
?>