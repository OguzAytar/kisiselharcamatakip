# KURULUM KILAVUZU - MSSQL VERSİYONU

## Sistem Gereksinimleri

✅ PHP 7.4+ (PDO_SQLSRV extension ile)
✅ Microsoft SQL Server 2016+ veya SQL Server Express
✅ IIS veya Apache/Nginx
✅ Windows (Windows Authentication için)
✅ İnternet bağlantısı (CDN için)

## Adım 1: PHP SQLSRV Driver Kurulumu

### 1.1 SQL Server için PHP Driver İndir
1. Microsoft'un resmi sitesinden PHP için SQL Server driver'ını indirin:
   https://docs.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server

2. PHP versiyonunuza uygun driver'ı seçin (örn: PHP 8.x için)

3. `php_pdo_sqlsrv_*.dll` ve `php_sqlsrv_*.dll` dosyalarını PHP'nin `ext` klasörüne kopyalayın

### 1.2 php.ini Dosyasını Düzenleyin
`php.ini` dosyasına şu satırları ekleyin:
```ini
extension=php_sqlsrv_81_ts_x64.dll
extension=php_pdo_sqlsrv_81_ts_x64.dll
```
(Dosya adlarını indirdiğiniz versiyona göre ayarlayın)

### 1.3 Restart
Web sunucunuzu (IIS/Apache) yeniden başlatın.

### 1.4 Kontrol
Bir `phpinfo.php` dosyası oluşturun:
```php
<?php phpinfo(); ?>
```
Sayfada "pdo_sqlsrv" ve "sqlsrv" extension'larının yüklü olduğunu kontrol edin.

## Adım 2: SQL Server'ı Yapılandırın

### 2.1 SQL Server Management Studio (SSMS) Açın
Windows Authentication ile bağlanın.

### 2.2 Veritabanını Oluşturun
1. SSMS'de "New Query" açın
2. `database.sql` dosyasının içeriğini kopyalayın
3. Query penceresine yapıştırın ve çalıştırın (F5)

Alternatif olarak, sadece şu komutları çalıştırabilirsiniz:
```sql
CREATE DATABASE kisisel_harcama_takip
COLLATE Turkish_CI_AS;
```
Sonra `database.sql` dosyasını tamamen çalıştırın.

### 2.3 Windows Authentication İzinlerini Kontrol Edin
Eğer IIS kullanıyorsanız:
1. SSMS'de Security > Logins bölümüne gidin
2. Web uygulamanızın çalıştığı kullanıcıyı (örn: `IIS APPPOOL\DefaultAppPool`) ekleyin
3. User Mapping'de `kisisel_harcama_takip` veritabanını seçin
4. `db_owner` rolünü verin

Eğer geliştirme ortamındaysanız ve kendi kullanıcınızla çalışıyorsanız, otomatik olarak erişiminiz olacaktır.

## Adım 3: Proje Dosyalarını Yerleştirin

### IIS Kullanıyorsanız:
`C:\inetpub\wwwroot\kisiselharcamatakip\` klasörüne kopyalayın

### XAMPP/Apache Kullanıyorsanız:
`C:\xampp\htdocs\kisiselharcamatakip\` klasörüne kopyalayın

## Adım 4: Yapılandırma Kontrolü

### 4.1 config.php Dosyasını Kontrol Edin
`includes/config.php` dosyasını açın:

```php
// SQL Server instance adını kontrol edin
define('DB_HOST', 'localhost'); // veya 'localhost\SQLEXPRESS'
```

Eğer SQL Server Express kullanıyorsanız:
```php
define('DB_HOST', 'localhost\SQLEXPRESS');
```

### 4.2 SQL Server Authentication Kullanmak İsterseniz
Windows Authentication yerine SQL Server Authentication kullanmak isterseniz:

1. SSMS'de SQL Server Authentication'ı etkinleştirin
2. Yeni bir login oluşturun (örn: `webapp_user`)
3. `config.php` dosyasındaki yorum satırlarını açın ve bilgileri girin

## Adım 5: Uygulamayı Test Edin

1. Tarayıcınızda açın:
   - IIS: `http://localhost/kisiselharcamatakip/`
   - Apache: `http://localhost/kisiselharcamatakip/`

2. "Kayıt Ol" sayfasına gidin ve yeni bir kullanıcı oluşturun

3. Giriş yapın ve dashboard'u görüntüleyin

## Sorun Giderme

### "could not find driver" Hatası
- PDO_SQLSRV extension yüklü değil
- `php.ini` dosyasını kontrol edin ve web sunucusunu yeniden başlatın

### "Login failed for user" Hatası
Windows Authentication kullanıyorsanız:
- IIS Application Pool'un kimliğini kontrol edin
- SQL Server'da bu kullanıcıya izin verildiğinden emin olun

### "Unable to open PDO connection" Hatası
- SQL Server servisinin çalıştığından emin olun
- Server adını kontrol edin (localhost\SQLEXPRESS vb.)
- Windows Firewall'da 1433 portunu kontrol edin

### Trigger Çalışmıyor
- Yeni kullanıcı kayıt olduğunda kategoriler otomatik oluşmuyor mu?
- SSMS'de trigger'ı kontrol edin:
```sql
SELECT * FROM sys.triggers WHERE name = 'trg_after_user_insert';
```

## Test Kullanıcısı Oluşturma (Opsiyonel)

```sql
-- Test kullanıcısı (Parola: 123456)
INSERT INTO users (ad, soyad, email, parola) VALUES 
(N'Test', N'Kullanıcı', 'test@test.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
```

## Başarılı Kurulum Kontrolü

Kurulum başarılı olduysa:
- ✅ Login sayfası görünüyor
- ✅ Kayıt olabiliyorsunuz
- ✅ Windows Authentication ile bağlanıyor
- ✅ Giriş yapabiliyorsunuz
- ✅ Dashboard görüntüleniyor
- ✅ Varsayılan kategoriler otomatik oluşturulmuş
- ✅ İşlem ekleyebiliyorsunuz

Hepsi tamam mı? Harika! Uygulamanızı kullanmaya başlayabilirsiniz! 🎉
