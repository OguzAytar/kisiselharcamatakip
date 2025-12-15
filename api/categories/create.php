<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$userId = requireAuth();
$data = getJsonInput();

// Validasyon
$errors = validateRequired($data, ['kategori_adi', 'tur']);

if (!empty($errors)) {
    sendError('Lütfen tüm zorunlu alanları doldurun', 400, $errors);
}

$kategoriAdi = sanitize($data['kategori_adi']);
$tur = $data['tur'];
$renk = isset($data['renk']) ? sanitize($data['renk']) : '#007bff';

// Validasyonlar
if (!in_array($tur, ['gelir', 'gider'])) {
    sendError('Geçersiz kategori türü', 400);
}

try {
    // Kategori oluştur
    $stmt = $conn->prepare("
        INSERT INTO categories (user_id, kategori_adi, tur, renk) 
        VALUES (?, ?, ?, ?)
    ");
    
    $stmt->execute([$userId, $kategoriAdi, $tur, $renk]);
    
    $categoryId = $conn->lastInsertId();
    
    // Oluşturulan kategoriyi getir
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$categoryId]);
    $category = $stmt->fetch();
    
    sendSuccess('Kategori eklendi', ['category' => $category], 201);
    
} catch (PDOException $e) {
    sendError('Kategori eklenirken hata oluştu', 500);
}
?>
