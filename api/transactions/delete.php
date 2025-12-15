<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$userId = requireAuth();

// URL'den ID al
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    sendError('Geçersiz işlem ID', 400);
}

try {
    // İşlem kontrolü ve silme
    $stmt = $conn->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    
    if ($stmt->rowCount() === 0) {
        sendError('İşlem bulunamadı veya silinemiyor', 404);
    }
    
    sendSuccess('İşlem silindi');
    
} catch (PDOException $e) {
    sendError('İşlem silinirken hata oluştu', 500);
}
?>
