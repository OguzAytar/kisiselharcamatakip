<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$userId = requireAuth();

try {
    // Bu ay istatistikleri
    $stmt = $conn->prepare("
        SELECT 
            COALESCE(SUM(CASE WHEN tur = 'gelir' THEN tutar ELSE 0 END), 0) as toplam_gelir,
            COALESCE(SUM(CASE WHEN tur = 'gider' THEN tutar ELSE 0 END), 0) as toplam_gider
        FROM transactions 
        WHERE user_id = ? AND MONTH(tarih) = MONTH(GETDATE()) AND YEAR(tarih) = YEAR(GETDATE())
    ");
    $stmt->execute([$userId]);
    $stats = $stmt->fetch();
    
    // Son işlemler
    $stmt = $conn->prepare("
        SELECT TOP 10 t.*, c.kategori_adi, c.renk 
        FROM transactions t
        JOIN categories c ON t.kategori_id = c.id
        WHERE t.user_id = ?
        ORDER BY t.tarih DESC, t.id DESC
    ");
    $stmt->execute([$userId]);
    $recent_transactions = $stmt->fetchAll();
    
    // Kategorilere göre harcamalar (bu ay)
    $stmt = $conn->prepare("
        SELECT c.kategori_adi, c.renk, SUM(t.tutar) as toplam
        FROM transactions t
        JOIN categories c ON t.kategori_id = c.id
        WHERE t.user_id = ? AND t.tur = 'gider' 
        AND MONTH(t.tarih) = MONTH(GETDATE()) AND YEAR(t.tarih) = YEAR(GETDATE())
        GROUP BY c.kategori_adi, c.renk
        ORDER BY toplam DESC
    ");
    $stmt->execute([$userId]);
    $expense_by_category = $stmt->fetchAll();
    
    sendSuccess('Dashboard verileri', [
        'stats' => $stats,
        'recent_transactions' => $recent_transactions,
        'expense_by_category' => $expense_by_category
    ]);
    
} catch (PDOException $e) {
    sendError('Dashboard verileri alınırken hata oluştu', 500);
}
?>
