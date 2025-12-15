<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$userId = requireAuth();
$data = getJsonInput();

// Validasyon
$errors = validateRequired($data, ['kategori_id', 'tur', 'tutar', 'tarih']);

if (!empty($errors)) {
    sendError('Lütfen tüm zorunlu alanları doldurun', 400, $errors);
}

$kategoriId = $data['kategori_id'];
$tur = $data['tur'];
$tutar = $data['tutar'];
$tarih = $data['tarih'];
$aciklama = isset($data['aciklama']) ? sanitize($data['aciklama']) : null;

// Validasyonlar
if (!in_array($tur, ['gelir', 'gider'])) {
    sendError('Geçersiz işlem türü', 400);
}

if (!validateNumber($tutar, 0.01)) {
    sendError('Geçersiz tutar', 400);
}

if (!validateDate($tarih)) {
    sendError('Geçersiz tarih formatı', 400);
}

try {
    // Kategori kontrolü
    $stmt = $conn->prepare("SELECT id FROM categories WHERE id = ? AND user_id = ?");
    $stmt->execute([$kategoriId, $userId]);
    
    if (!$stmt->fetch()) {
        sendError('Kategori bulunamadı', 404);
    }
    
    // İşlem oluştur
    $stmt = $conn->prepare("
        INSERT INTO transactions (user_id, kategori_id, tur, tutar, tarih, aciklama) 
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    $stmt->execute([$userId, $kategoriId, $tur, $tutar, $tarih, $aciklama]);
    
    $transactionId = $conn->lastInsertId();
    
    // Oluşturulan işlemi getir
    $stmt = $conn->prepare("
        SELECT t.*, c.kategori_adi, c.renk 
        FROM transactions t
        JOIN categories c ON t.kategori_id = c.id
        WHERE t.id = ?
    ");
    $stmt->execute([$transactionId]);
    $transaction = $stmt->fetch();
    
    sendSuccess('İşlem eklendi', ['transaction' => $transaction], 201);
    
} catch (PDOException $e) {
    sendError('İşlem eklenirken hata oluştu', 500);
}
?>
