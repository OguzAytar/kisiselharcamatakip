<?php
// CORS Headers - Frontend'den API çağrılarına izin ver
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=UTF-8');

// OPTIONS request için hemen çık
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Veritabanı Bağlantı Ayarları - MSSQL
define('DB_HOST', 'localhost');
define('DB_NAME', 'kisisel_harcama_takip');
define('DB_USER', 'nc');
define('DB_PASS', 'nc!.42');

// Windows Authentication kullanıldığı için kullanıcı adı ve şifre gerekmiyor
// SQL Server Authentication kullanmak isterseniz aşağıdaki satırları açın:
// define('DB_USER', 'sa');
// define('DB_PASS', 'your_password');

// Uygulama Ayarları
define('APP_NAME', 'Kişisel Harcama Takip');
define('JWT_SECRET', 'your-secret-key-change-this-in-production'); // Güvenlik için değiştirin!
define('JWT_EXPIRATION', 86400); // 24 saat

// Hata Raporlama
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Europe/Istanbul');

// Veritabanı Bağlantısı - MSSQL PDO
try {
    // SQL Server Authentication ile bağlantı
    $conn = new PDO(
        "sqlsrv:Server=" . DB_HOST . ";Database=" . DB_NAME . ";TrustServerCertificate=yes",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Veritabanı bağlantı hatası',
        'error' => $e->getMessage()
    ]);
    exit();
}

// Session Başlat
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
