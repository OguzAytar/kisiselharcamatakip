<?php
// Basit veritabanı bağlantı testi
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/html; charset=UTF-8');

echo "<html><head><title>DB Test</title></head><body><pre>";
echo "=== SQL Server Bağlantı Testi ===\n\n";

// PDO SQLSRV uzantısı yüklü mü?
if (!extension_loaded('pdo_sqlsrv')) {
    echo json_encode([
        'success' => false,
        'error' => 'PDO_SQLSRV uzantısı yüklü değil! PHP yapılandırmasını kontrol edin.',
        'extensions' => get_loaded_extensions()
    ], JSON_PRETTY_PRINT);
    exit;
}

echo "✓ PDO_SQLSRV uzantısı yüklü\n\n";

// Bağlantı testi - nc kullanıcısı
echo "--- Bağlantı Testi ---\n";
echo "Server: localhost\n";
echo "Database: kisisel_harcama_takip\n";
echo "User: nc\n\n";

try {
    $conn = new PDO(
        "sqlsrv:Server=localhost;Database=kisisel_harcama_takip;TrustServerCertificate=yes",
        'nc',
        'nc!.42',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 5
        ]
    );

    echo "✓ BAŞARILI! Bağlantı kuruldu.\n\n";

    // Veritabanı versiyonunu kontrol et
    $stmt = $conn->query("SELECT @@VERSION as version, @@SERVERNAME as servername");
    $version = $stmt->fetch();
    echo "Server Name: {$version['servername']}\n";
    echo "SQL Server Version: " . substr($version['version'], 0, 100) . "...\n\n";

    // Tabloları kontrol et
    $stmt = $conn->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "✓ Users tablosunda {$result['count']} kayıt var.\n";

    $stmt = $conn->query("SELECT COUNT(*) as count FROM categories");
    $result = $stmt->fetch();
    echo "✓ Categories tablosunda {$result['count']} kayıt var.\n";

    $stmt = $conn->query("SELECT COUNT(*) as count FROM transactions");
    $result = $stmt->fetch();
    echo "✓ Transactions tablosunda {$result['count']} kayıt var.\n\n";

    echo "✓✓✓ config.php ayarları DOĞRU! ✓✓✓\n";
    echo "Uygulama kullanıma hazır!\n";
} catch (PDOException $e) {
    echo "✗ HATA: " . $e->getMessage() . "\n\n";
    echo "ÇÖZÜM:\n";
    echo "1. SQL Server'ın çalıştığından emin olun\n";
    echo "2. database.sql dosyasını SSMS'te çalıştırın\n";
    echo "3. 'nc' kullanıcısının veritabanına erişimi olduğunu kontrol edin\n";
    echo "</pre></body></html>";
}
