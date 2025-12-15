<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$userId = requireAuth();

// URL'den ID al
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    sendError('Geçersiz kategori ID', 400);
}

try {
    // Bu kategoride işlem var mı kontrol et
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM transactions WHERE kategori_id = ?");
    $stmt->execute([$id]);
    $result = $stmt->fetch();
    
    if ($result['count'] > 0) {
        sendError('Bu kategoriye ait işlemler var. Önce işlemleri silmelisiniz.', 400);
    }
    
    // Kategori kontrolü ve silme
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    
    if ($stmt->rowCount() === 0) {
        sendError('Kategori bulunamadı veya silinemiyor', 404);
    }
    
    sendSuccess('Kategori silindi');
    
} catch (PDOException $e) {
    sendError('Kategori silinirken hata oluştu', 500);
}
?>
