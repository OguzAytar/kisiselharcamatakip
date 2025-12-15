<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$userId = requireAuth();

try {
    $query = "SELECT t.*, c.kategori_adi, c.renk 
              FROM transactions t
              JOIN categories c ON t.kategori_id = c.id
              WHERE t.user_id = ?";
    
    $params = [$userId];
    
    // Filtreleme
    if (isset($_GET['tur']) && in_array($_GET['tur'], ['gelir', 'gider'])) {
        $query .= " AND t.tur = ?";
        $params[] = $_GET['tur'];
    }
    
    if (isset($_GET['kategori_id']) && is_numeric($_GET['kategori_id'])) {
        $query .= " AND t.kategori_id = ?";
        $params[] = $_GET['kategori_id'];
    }
    
    if (isset($_GET['baslangic_tarih']) && validateDate($_GET['baslangic_tarih'])) {
        $query .= " AND t.tarih >= ?";
        $params[] = $_GET['baslangic_tarih'];
    }
    
    if (isset($_GET['bitis_tarih']) && validateDate($_GET['bitis_tarih'])) {
        $query .= " AND t.tarih <= ?";
        $params[] = $_GET['bitis_tarih'];
    }
    
    $query .= " ORDER BY t.tarih DESC, t.id DESC";
    
    // Limit (MSSQL TOP)
    $limit = isset($_GET['limit']) && is_numeric($_GET['limit']) ? (int)$_GET['limit'] : 100;
    $query = str_replace("SELECT t.*", "SELECT TOP $limit t.*", $query);
    
    $stmt = $conn->prepare($query);
    $stmt->execute($params);
    $transactions = $stmt->fetchAll();
    
    sendSuccess('İşlemler listelendi', ['transactions' => $transactions]);
    
} catch (PDOException $e) {
    sendError('İşlemler listelenirken hata oluştu', 500);
}
?>
