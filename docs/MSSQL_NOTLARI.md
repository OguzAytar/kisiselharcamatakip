# MSSQL Geçiş Notları

## Yapılan Değişiklikler

Bu proje MySQL'den Microsoft SQL Server'a taşındı. Aşağıda yapılan temel değişiklikler listelenmiştir:

### 1. Veritabanı Sözdizimi Değişiklikleri

#### AUTO_INCREMENT → IDENTITY
```sql
-- MySQL
id INT AUTO_INCREMENT PRIMARY KEY

-- MSSQL
id INT IDENTITY(1,1) PRIMARY KEY
```

#### VARCHAR → NVARCHAR
Türkçe karakter desteği için VARCHAR yerine NVARCHAR kullanıldı.

#### ENUM → CHECK Constraint
```sql
-- MySQL
tur ENUM('gelir', 'gider') NOT NULL

-- MSSQL
tur NVARCHAR(10) NOT NULL CHECK (tur IN ('gelir', 'gider'))
```

#### TIMESTAMP → DATETIME2
```sql
-- MySQL
kayit_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP

-- MSSQL
kayit_tarihi DATETIME2 DEFAULT GETDATE()
```

#### TEXT → NVARCHAR(MAX)
```sql
-- MySQL
aciklama TEXT

-- MSSQL
aciklama NVARCHAR(MAX)
```

### 2. Trigger Değişiklikleri

#### MySQL Trigger
```sql
DELIMITER //
CREATE TRIGGER after_user_insert 
AFTER INSERT ON users
FOR EACH ROW
BEGIN
    INSERT INTO categories (user_id, kategori_adi, tur, renk) VALUES
    (NEW.id, 'Maaş', 'gelir', '#28a745');
END//
DELIMITER ;
```

#### MSSQL Trigger
```sql
CREATE TRIGGER trg_after_user_insert
ON users
AFTER INSERT
AS
BEGIN
    SET NOCOUNT ON;
    DECLARE @user_id INT;
    SELECT @user_id = id FROM inserted;
    
    INSERT INTO categories (user_id, kategori_adi, tur, renk) VALUES
    (@user_id, N'Maaş', 'gelir', '#28a745');
END;
GO
```

### 3. PHP PDO Bağlantı Değişiklikleri

#### MySQL PDO
```php
$conn = new PDO(
    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
    DB_USER,
    DB_PASS,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]
);
```

#### MSSQL PDO (Windows Authentication)
```php
$conn = new PDO(
    "sqlsrv:Server=" . DB_HOST . ";Database=" . DB_NAME,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::SQLSRV_ATTR_ENCODING => PDO::SQLSRV_ENCODING_UTF8
    ]
);
```

### 4. SQL Sorgu Değişiklikleri

#### LIMIT → TOP
```sql
-- MySQL
SELECT * FROM transactions ORDER BY tarih DESC LIMIT 10

-- MSSQL
SELECT TOP 10 * FROM transactions ORDER BY tarih DESC
```

#### Tarih Fonksiyonları
```sql
-- MySQL
CURRENT_DATE()
CURDATE()
NOW()
DATE_SUB(CURDATE(), INTERVAL 12 MONTH)

-- MSSQL
GETDATE()
GETDATE()
GETDATE()
DATEADD(MONTH, -12, GETDATE())
```

#### DATE_FORMAT → FORMAT
```sql
-- MySQL
DATE_FORMAT(tarih, '%Y-%m')

-- MSSQL
FORMAT(tarih, 'yyyy-MM')
```

#### GROUP BY Farkları
MSSQL, GROUP BY'da aggregate olmayan tüm sütunları gerektirir:

```sql
-- MySQL (c.id yeterli)
SELECT c.kategori_adi, c.renk, SUM(t.tutar) as toplam
FROM transactions t
JOIN categories c ON t.kategori_id = c.id
GROUP BY c.id

-- MSSQL (tüm non-aggregate sütunlar gerekli)
SELECT c.kategori_adi, c.renk, SUM(t.tutar) as toplam
FROM transactions t
JOIN categories c ON t.kategori_id = c.id
GROUP BY c.kategori_adi, c.renk
```

### 5. Collation (Karakter Sıralaması)

MySQL: `utf8mb4_unicode_ci`
MSSQL: `Turkish_CI_AS` (Case-Insensitive, Accent-Sensitive)

### 6. String Literal'leri

Türkçe karakterler için MSSQL'de N prefix kullanılır:

```sql
-- MSSQL
INSERT INTO categories (kategori_adi) VALUES (N'Ulaşım');
```

## Windows Authentication vs SQL Server Authentication

### Windows Authentication (Varsayılan)
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'kisisel_harcama_takip');

$conn = new PDO(
    "sqlsrv:Server=" . DB_HOST . ";Database=" . DB_NAME,
    null,
    null,
    [...options...]
);
```

### SQL Server Authentication
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'sa');
define('DB_PASS', 'your_password');
define('DB_NAME', 'kisisel_harcama_takip');

$conn = new PDO(
    "sqlsrv:Server=" . DB_HOST . ";Database=" . DB_NAME,
    DB_USER,
    DB_PASS,
    [...options...]
);
```

## Gerekli PHP Extension'ları

1. **pdo_sqlsrv** - PDO driver for SQL Server
2. **sqlsrv** - Microsoft SQL Server driver

İndirme: https://docs.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server

## SQL Server Instance Adları

- **Varsayılan instance:** `localhost` veya `(local)`
- **Named instance (Express):** `localhost\SQLEXPRESS`
- **Uzak sunucu:** `server_name\instance_name`
- **Port belirtme:** `localhost,1433`

## Performans Notları

- MSSQL'de indexler MySQL'e benzer şekilde çalışır
- Execution Plan'leri SQL Server Management Studio'da incelenebilir
- `SET STATISTICS TIME ON` ile sorgu sürelerini ölçebilirsiniz

## Güvenlik

- Windows Authentication kullanımı önerilir (daha güvenli)
- SQL Server Authentication kullanıyorsanız güçlü parola seçin
- Firewall kurallarını kontrol edin (varsayılan port: 1433)
- SQL Server'ı en son güncellemelerle güncel tutun

## Yedekleme

SQL Server Management Studio kullanarak:

```sql
BACKUP DATABASE kisisel_harcama_takip
TO DISK = 'C:\Backups\kisisel_harcama_takip.bak'
WITH FORMAT, NAME = 'Full Backup';
```

Geri yükleme:

```sql
RESTORE DATABASE kisisel_harcama_takip
FROM DISK = 'C:\Backups\kisisel_harcama_takip.bak'
WITH REPLACE;
```

## Test Etme

1. SQL Server servisinin çalıştığını doğrulayın
2. SSMS ile bağlantı kurun
3. database.sql dosyasını çalıştırın
4. Web uygulamasını tarayıcıda açın
5. Yeni kullanıcı kaydı oluşturun
6. Trigger'ın çalıştığını kontrol edin (kategoriler otomatik oluşmalı)
7. İşlem ekleme/silme işlemlerini test edin
8. Raporları kontrol edin

## Sık Karşılaşılan Hatalar

### "Login failed for user"
- Windows Authentication izinlerini kontrol edin
- SQL Server Authentication kullanıyorsanız Mixed Mode'un aktif olduğundan emin olun

### "A network-related or instance-specific error"
- SQL Server Browser servisinin çalıştığından emin olun
- SQL Server'ın TCP/IP protokolünü dinlediğinden emin olun
- Firewall ayarlarını kontrol edin

### "Invalid object name"
- Doğru veritabanına bağlandığınızdan emin olun
- `USE kisisel_harcama_takip` komutunu çalıştırın

## Ek Kaynaklar

- [Microsoft SQL Server Dokümantasyonu](https://docs.microsoft.com/en-us/sql/sql-server/)
- [PHP SQL Server Driver](https://docs.microsoft.com/en-us/sql/connect/php/)
- [T-SQL Reference](https://docs.microsoft.com/en-us/sql/t-sql/)
