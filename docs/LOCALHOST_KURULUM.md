# Basit Kurulum Kılavuzu - Localhost için

Bu kurulum tamamen **localhost'ta geliştirme** için tasarlanmıştır. IIS, Apache gibi web sunucularına **gerek yoktur**.

## 📋 Gereksinimler

- ✅ Windows 10/11
- ✅ SQL Server Management Studio (SSMS) - Kurulu ✓
- ✅ PHP 8.x (kuracağız)
- ✅ Visual Studio Code (önerilen)

## 🚀 Adım Adım Kurulum

### 1. PHP Kurulumu

#### 1.1 PHP İndir
1. https://windows.php.net/download/ adresine gidin
2. **PHP 8.2** (veya 8.3) için **"VS16 x64 Thread Safe"** ZIP dosyasını indirin
3. Örnek: `php-8.2.x-Win32-vs16-x64.zip`

#### 1.2 PHP'yi Çıkart ve Yerleştir
1. İndirdiğiniz ZIP dosyasını açın
2. `C:\php` klasörüne çıkartın
3. Klasör yapısı: `C:\php\php.exe` olmalı

#### 1.3 PHP'yi PATH'e Ekle
1. **Başlat** menüsünde "environment" yazın
2. **"Edit the system environment variables"** seçin
3. **"Environment Variables"** butonuna tıklayın
4. **"System variables"** altında **"Path"** seçin ve **"Edit"** tıklayın
5. **"New"** butonuna tıklayın
6. `C:\php` yazın
7. Tüm pencereleri **"OK"** ile kapatın

#### 1.4 PHP'yi Test Et
Yeni bir **Command Prompt** veya **PowerShell** açın:
```powershell
php -v
```
Çıktı: `PHP 8.2.x` görmelisiniz.

---

### 2. PHP SQLSRV Driver Kurulumu (ÖNEMLİ!)

#### 2.1 Microsoft Drivers for PHP İndir
1. https://github.com/microsoft/msphpsql/releases adresine gidin
2. En son sürümü bulun (örn: 5.12.0)
3. **"Windows-8.2.zip"** dosyasını indirin (PHP versiyonunuza göre)

#### 2.2 Driver Dosyalarını Kopyala
1. İndirdiğiniz ZIP'i açın
2. İçinden şu dosyaları bulun:
   - `php_sqlsrv_82_ts_x64.dll`
   - `php_pdo_sqlsrv_82_ts_x64.dll`
3. Bu dosyaları `C:\php\ext` klasörüne kopyalayın

> **Not:** Eğer `ext` klasörü yoksa oluşturun: `C:\php\ext`

#### 2.3 php.ini Dosyasını Düzenle

1. `C:\php` klasöründe `php.ini-development` dosyasını bulun
2. Kopyalayıp adını **`php.ini`** olarak değiştirin
3. `php.ini` dosyasını **Notepad** veya **VSCode** ile açın
4. Şu satırları bulun ve noktalı virgülü (**;**) kaldırın:

```ini
;extension_dir = "ext"
```
Şöyle yapın:
```ini
extension_dir = "ext"
```

5. Dosyanın en altına şu satırları ekleyin:

```ini
; SQL Server Extensions
extension=php_sqlsrv_82_ts_x64.dll
extension=php_pdo_sqlsrv_82_ts_x64.dll
```

> **Önemli:** Dosya adları indirdiğiniz driver'a göre değişebilir (82 yerine 83 olabilir)

6. Kaydedin ve kapatın

#### 2.4 Driver'ları Test Et
Yeni bir Command Prompt açın:
```powershell
php -m | findstr sqlsrv
```

Çıktı:
```
pdo_sqlsrv
sqlsrv
```
Bu iki satırı görmelisiniz. Görmüyorsanız php.ini'de hata var demektir.

---

### 3. Veritabanı Kurulumu

#### 3.1 SQL Server Management Studio (SSMS) Açın
Windows Authentication ile bağlanın.

#### 3.2 Veritabanını Oluştur

1. **New Query** butonuna tıklayın
2. Proje klasöründeki `database.sql` dosyasını açın
3. İçeriği kopyalayıp SSMS'e yapıştırın
4. **F5** veya **Execute** ile çalıştırın

Alternatif olarak SSMS'de:
1. File → Open → File
2. `database.sql` dosyasını seçin
3. **F5** ile çalıştırın

#### 3.3 Veritabanını Kontrol Et

Sol panelde **Databases** klasörüne sağ tıklayın → **Refresh**

`kisisel_harcama_takip` veritabanını görmelisiniz.

---

### 4. Projeyi Çalıştırma

#### 4.1 Proje Klasörünü Aç
VSCode'da: **File → Open Folder** → Proje klasörünü seçin

#### 4.2 Terminal Aç
VSCode'da: **Terminal → New Terminal** (veya <kbd>Ctrl</kbd>+<kbd>`</kbd>)

#### 4.3 Sunucuyu Başlat

Terminalde şu komutu çalıştırın:

```powershell
cd public
php -S localhost:8000
```

Çıktı:
```
[Fri Dec 13 10:00:00 2025] PHP 8.2.x Development Server (http://localhost:8000) started
```

#### 4.4 Tarayıcıda Aç

Tarayıcınızda şu adresi açın:
```
http://localhost:8000
```

🎉 Login sayfasını görmelisiniz!

---

### 5. VSCode Debug Yapılandırması

#### 5.1 Xdebug Kur (Opsiyonel ama Önerilen)

1. https://xdebug.org/download adresine gidin
2. PHP 8.2 için **"VS16 (2019) x86_64 Thread Safe"** DLL'i indirin
3. `php_xdebug.dll` dosyasını `C:\php\ext` klasörüne kopyalayın

4. `php.ini` dosyasının sonuna ekleyin:
```ini
[xdebug]
zend_extension=php_xdebug.dll
xdebug.mode=debug
xdebug.start_with_request=yes
xdebug.client_port=9003
```

5. PHP'yi yeniden başlatın (sunucuyu durdurup tekrar başlatın)

#### 5.2 VSCode PHP Debug Extension Kur

1. VSCode'da **Extensions** (<kbd>Ctrl</kbd>+<kbd>Shift</kbd>+<kbd>X</kbd>)
2. "PHP Debug" ara
3. **Felix Becker** tarafından yapılan extension'ı kur

#### 5.3 Launch.json Oluştur

1. VSCode'da **Run and Debug** (<kbd>Ctrl</kbd>+<kbd>Shift</kbd>+<kbd>D</kbd>)
2. **"create a launch.json file"** tıklayın
3. **PHP** seçin

`.vscode/launch.json` dosyası oluşturulacak.

---

### 6. İlk Kullanım

#### 6.1 Kayıt Ol
1. http://localhost:8000 adresine gidin
2. **"Kayıt Ol"** linkine tıklayın
3. Bilgilerinizi doldurun
4. **Kayıt Ol** butonuna tıklayın
5. Otomatik olarak dashboard'a yönlendirileceksiniz

#### 6.2 Kategorileri Kontrol Et
Kayıt olduğunuzda otomatik olarak varsayılan kategoriler oluşturulmalı (Trigger sayesinde).

SSMS'de kontrol edin:
```sql
SELECT * FROM categories;
```

---

## 🛠️ Kolay Başlatma Script'i

Projeyi her seferinde daha kolay başlatmak için bir script oluşturun:

`start.bat` dosyası oluşturun (proje klasörünün kök dizinine):

```batch
@echo off
echo Kisisel Harcama Takip Uygulamasi Baslatiliyor...
echo.
echo Tarayicinizda su adresi acin: http://localhost:8000
echo.
echo Durdurmak icin Ctrl+C basin
echo.
cd public
php -S localhost:8000
```

Artık projeyi çalıştırmak için sadece `start.bat` dosyasına çift tıklayın!

---

## 🐛 Sorun Giderme

### PHP bulunamıyor hatası
```powershell
php -v
```
Çalışmıyorsa:
- PATH'e eklenmiş mi kontrol edin
- Command Prompt'u YENİDEN açın (PATH değişiklikleri için)

### "could not find driver" hatası
SQLSRV extension kurulmamış. Adım 2'yi tekrar kontrol edin:
```powershell
php -m | findstr sqlsrv
```

### "Login failed for user" hatası
- SQL Server servisinin çalıştığından emin olun
- `api/includes/config.php` dosyasında server adını kontrol edin:
  ```php
  define('DB_HOST', 'localhost'); // veya 'localhost\SQLEXPRESS'
  ```

### Port 8000 kullanılıyor hatası
Farklı bir port kullanın:
```powershell
php -S localhost:8080
```

### Sayfa açılmıyor
1. Sunucu çalışıyor mu kontrol edin (Terminal'de mesaj var mı?)
2. Doğru adresi açıyor musunuz? `http://localhost:8000`
3. `public` klasöründen başlattınız mı?

### CSS yüklenmiyor
İnternet bağlantınızı kontrol edin (Bootstrap CDN için gerekli)

---

## 📝 Günlük Kullanım

### Projeyi Başlatma
1. VSCode'da proje klasörünü aç
2. Terminal aç (<kbd>Ctrl</kbd>+<kbd>`</kbd>)
3. Komut:
   ```powershell
   cd public
   php -S localhost:8000
   ```
4. Tarayıcıda: `http://localhost:8000`

### Debug Yaparken
1. VSCode'da breakpoint koy (satır numarasının soluna tıkla)
2. **F5** ile debug başlat
3. Tarayıcıda işlem yap
4. VSCode'da kod adım adım çalışacak

### Sunucuyu Durdurma
Terminal'de <kbd>Ctrl</kbd>+<kbd>C</kbd>

---

## ✅ Kurulum Kontrol Listesi

- [ ] PHP kuruldu ve `php -v` çalışıyor
- [ ] SQLSRV extension kuruldu (`php -m | findstr sqlsrv` çalışıyor)
- [ ] SSMS'de veritabanı oluşturuldu
- [ ] `php -S localhost:8000` komutu çalışıyor
- [ ] Tarayıcıda login sayfası açılıyor
- [ ] Kayıt olabiliyorsunuz
- [ ] Dashboard görünüyor
- [ ] Kategoriler otomatik oluşmuş

Hepsi ✅ ise kurulum tamamlandı! 🎉

---

## 💡 İpuçları

- Sunucu çalışırken Terminal penceresi açık kalmalı
- Her kod değişikliğinde sayfa yenilemeniz yeterli (sunucuyu yeniden başlatmanıza gerek yok)
- API hatalarını görmek için **Tarayıcı Console** açın (<kbd>F12</kbd> → Console)
- PHP hatalarını görmek için **Terminal** penceresine bakın

## 🎓 Öğrenme Kaynakları

- PHP Dokümantasyonu: https://www.php.net/manual/tr/
- SQL Server: https://docs.microsoft.com/en-us/sql/
- JavaScript: https://developer.mozilla.org/tr/docs/Web/JavaScript
- Bootstrap: https://getbootstrap.com/docs/5.3/

---

**Hazır!** Artık localhost'ta geliştirme yapabilirsiniz. Sorularınız için API_README.md dosyasına bakın.
