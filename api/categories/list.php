<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$userId = requireAuth();

try {
    $stmt = $conn->prepare("SELECT * FROM categories WHERE user_id = ? ORDER BY tur, kategori_adi");
    $stmt->execute([$userId]);
    $categories = $stmt->fetchAll();
    
    sendSuccess('Kategoriler listelendi', ['categories' => $categories]);
    
} catch (PDOException $e) {
    sendError('Kategoriler listelenirken hata oluştu', 500);
}
?>
