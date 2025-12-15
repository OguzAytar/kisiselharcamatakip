# 🚀 Hızlı Başlangıç

## 5 Dakikada Kurulum

### 1️⃣ PHP Kur
- https://windows.php.net/download/ → **PHP 8.2 VS16 x64 Thread Safe** indir
- `C:\php` klasörüne çıkart
- PATH'e ekle

### 2️⃣ SQLSRV Driver Kur
- https://github.com/microsoft/msphpsql/releases → **Windows-8.2.zip** indir
- `php_sqlsrv_*.dll` ve `php_pdo_sqlsrv_*.dll` dosyalarını `C:\php\ext` klasörüne kopyala
- `php.ini` dosyasına ekle:
  ```ini
  extension_dir = "ext"
  extension=php_sqlsrv_82_ts_x64.dll
  extension=php_pdo_sqlsrv_82_ts_x64.dll
  ```

### 3️⃣ Veritabanını Oluştur
- SSMS'de `database.sql` dosyasını çalıştır

### 4️⃣ Başlat
- `start.bat` dosyasına çift tıkla
- Tarayıcıda `http://localhost:8000` aç

## ✅ Kontrol

```powershell
# PHP kurulu mu?
php -v

# SQLSRV yüklü mü?
php -m | findstr sqlsrv
```

## 📖 Detaylı Kurulum

Adım adım anlatım için → **[LOCALHOST_KURULUM.md](LOCALHOST_KURULUM.md)**

## 🆘 Yardım

- Sorun mu yaşıyorsunuz? → LOCALHOST_KURULUM.md → "Sorun Giderme" bölümü
- API nasıl kullanılır? → API_README.md
- MySQL'den MSSQL'e geçtik mi? → MSSQL_NOTLARI.md
