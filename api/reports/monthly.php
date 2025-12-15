<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$userId = requireAuth();

$year = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');

try {
    // Aylık özet
    $stmt = $conn->prepare("
        SELECT 
            COALESCE(SUM(CASE WHEN tur = 'gelir' THEN tutar ELSE 0 END), 0) as toplam_gelir,
            COALESCE(SUM(CASE WHEN tur = 'gider' THEN tutar ELSE 0 END), 0) as toplam_gider
        FROM transactions 
        WHERE user_id = ? AND YEAR(tarih) = ? AND MONTH(tarih) = ?
    ");
    $stmt->execute([$userId, $year, $month]);
    $monthly_stats = $stmt->fetch();
    
    // Kategorilere göre giderler
    $stmt = $conn->prepare("
        SELECT c.kategori_adi, c.renk, SUM(t.tutar) as toplam
        FROM transactions t
        JOIN categories c ON t.kategori_id = c.id
        WHERE t.user_id = ? AND t.tur = 'gider' AND YEAR(t.tarih) = ? AND MONTH(t.tarih) = ?
        GROUP BY c.kategori_adi, c.renk
        ORDER BY toplam DESC
    ");
    $stmt->execute([$userId, $year, $month]);
    $expense_by_category = $stmt->fetchAll();
    
    // Kategorilere göre gelirler
    $stmt = $conn->prepare("
        SELECT c.kategori_adi, c.renk, SUM(t.tutar) as toplam
        FROM transactions t
        JOIN categories c ON t.kategori_id = c.id
        WHERE t.user_id = ? AND t.tur = 'gelir' AND YEAR(t.tarih) = ? AND MONTH(t.tarih) = ?
        GROUP BY c.kategori_adi, c.renk
        ORDER BY toplam DESC
    ");
    $stmt->execute([$userId, $year, $month]);
    $income_by_category = $stmt->fetchAll();
    
    // Aylık trend (Son 12 ay)
    $stmt = $conn->prepare("
        SELECT 
            FORMAT(tarih, 'yyyy-MM') as ay,
            COALESCE(SUM(CASE WHEN tur = 'gelir' THEN tutar ELSE 0 END), 0) as gelir,
            COALESCE(SUM(CASE WHEN tur = 'gider' THEN tutar ELSE 0 END), 0) as gider
        FROM transactions 
        WHERE user_id = ? AND tarih >= DATEADD(MONTH, -12, GETDATE())
        GROUP BY FORMAT(tarih, 'yyyy-MM')
        ORDER BY ay
    ");
    $stmt->execute([$userId]);
    $monthly_trend = $stmt->fetchAll();
    
    sendSuccess('Rapor verileri', [
        'monthly_stats' => $monthly_stats,
        'expense_by_category' => $expense_by_category,
        'income_by_category' => $income_by_category,
        'monthly_trend' => $monthly_trend,
        'year' => $year,
        'month' => $month
    ]);
    
} catch (PDOException $e) {
    sendError('Rapor verileri alınırken hata oluştu: ' . $e->getMessage(), 500);
}
?>
