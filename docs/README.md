# Kişisel Harcama Takip Uygulaması

Modern **Frontend/Backend** mimarisinde geliştirilmiş, gelir ve gider takip uygulaması.

## 🎯 Özellikler

- ✅ **REST API** mimarisi (Frontend/Backend ayrımı)
- ✅ Kullanıcı kayıt ve giriş sistemi
- ✅ Gelir ve gider ekleme
- ✅ Özel kategori oluşturma
- ✅ Dashboard ile özet görüntüleme
- ✅ Grafiklerle detaylı raporlar
- ✅ Responsive tasarım (Bootstrap 5)
- ✅ **MSSQL** veritabanı desteği
- ✅ **Windows Authentication**

## 🚀 Hızlı Başlangıç

### Localhost'ta Çalıştırma (Önerilen)

1. **[LOCALHOST_KURULUM.md](LOCALHOST_KURULUM.md)** dosyasını açın
2. Adım adım talimatları takip edin
3. `start.bat` dosyasına çift tıklayın
4. Tarayıcıda `http://localhost:8000` açın

**Tek komutla başlatma:**
```bash
start.bat
```

## 📁 Proje Yapısı

```
kisiselharcamatakip/
├── public/              # Frontend (HTML/CSS/JS)
│   ├── login.html
│   ├── register.html
│   ├── dashboard.html
│   └── assets/
│       ├── css/
│       ├── js/
│       └── images/
│
├── api/                 # Backend (REST API)
│   ├── auth/
│   ├── transactions/
│   ├── categories/
│   ├── reports/
│   └── includes/
│
├── database.sql         # MSSQL şema
├── start.bat           # Hızlı başlatma
└── .vscode/            # VSCode debug yapılandırması
```

## 💻 Teknolojiler

### Frontend
- HTML5, CSS3, JavaScript (ES6+)
- Bootstrap 5.3
- Chart.js 4.4
- Fetch API

### Backend
- PHP 8.x
- PDO (MSSQL)
- REST API
- Session-based Authentication

### Veritabanı
- Microsoft SQL Server 2016+
- Windows Authentication
- T-SQL

## 📚 Dokümantasyon

- **[LOCALHOST_KURULUM.md](LOCALHOST_KURULUM.md)** - Localhost kurulum kılavuzu (başlangıç için)
- **[API_README.md](API_README.md)** - API dokümantasyonu ve kullanım örnekleri
- **[MSSQL_NOTLARI.md](MSSQL_NOTLARI.md)** - MySQL'den MSSQL'e geçiş notları

## 🛠️ Geliştirme

### Gereksinimler
- PHP 8.x + SQLSRV extension
- SQL Server Management Studio (SSMS)
- Visual Studio Code (önerilen)

### Debug
VSCode'da **F5** ile debug modu başlatılır. Xdebug otomatik yapılandırılmıştır.

### Sunucu Başlatma
```bash
cd public
php -S localhost:8000
```

## 🐛 Sorun Giderme

Sorun yaşıyorsanız [LOCALHOST_KURULUM.md](LOCALHOST_KURULUM.md) dosyasındaki "Sorun Giderme" bölümüne bakın.

## 📝 API Kullanımı

```javascript
// Login
const response = await API.post('/auth/login.php', {
  email: 'user@example.com',
  parola: '123456'
});

// İşlem ekle
const result = await API.post('/transactions/create.php', {
  kategori_id: 1,
  tur: 'gider',
  tutar: 150.50,
  tarih: '2025-12-13'
});
```

Detaylı API dokümantasyonu için [API_README.md](API_README.md) dosyasına bakın.

## 🎯 TODO

- [ ] transactions.html - İşlem yönetimi sayfası
- [ ] categories.html - Kategori yönetimi sayfası
- [ ] reports.html - Detaylı raporlar sayfası
- [ ] Profil sayfası
- [ ] Excel export

## 📄 Lisans

Bu proje eğitim amaçlı geliştirilmiştir.

## 🙏 Katkıda Bulunma

1. Projeyi fork edin
2. Feature branch oluşturun (`git checkout -b feature/amazing-feature`)
3. Commit edin (`git commit -m 'Add some amazing feature'`)
4. Push edin (`git push origin feature/amazing-feature`)
5. Pull Request açın

---

**İyi çalışmalar!** 🚀

### 6. Uygulamayı Başlatın

Tarayıcınızda şu adresi açın:

```
http://localhost/kisiselharcamatakip/
```

## Kullanım

### Kayıt Olma
1. Ana sayfada "Kayıt Ol" butonuna tıklayın
2. Gerekli bilgileri doldurun
3. Kayıt olduktan sonra giriş yapın

### İşlem Ekleme
1. Dashboard'a gidin
2. "İşlemler" menüsünden "Yeni İşlem" butonuna tıklayın
3. Tür (Gelir/Gider), kategori, tutar ve tarih bilgilerini girin
4. Opsiyonel olarak açıklama ekleyin

### Kategori Yönetimi
1. "Kategoriler" menüsüne gidin
2. "Yeni Kategori" butonuna tıklayın
3. Kategori adı, tür ve renk seçin

### Raporları Görüntüleme
1. "Raporlar" menüsüne gidin
2. Yıl ve ay seçerek filtreleme yapın
3. Grafikleri ve istatistikleri inceleyin

## Dizin Yapısı

```
kisiselharcamatakip/
├── includes/
│   ├── config.php          # Veritabanı ve uygulama ayarları
│   ├── functions.php       # Yardımcı fonksiyonlar
│   └── navbar.php          # Navigasyon menüsü
├── css/
│   └── style.css           # Özel stil dosyası
├── js/                     # JavaScript dosyaları (gelecek geliştirmeler için)
├── assets/
│   └── images/            # Görseller
├── database.sql           # Veritabanı şeması
├── index.php              # Ana sayfa (login'e yönlendirir)
├── register.php           # Kayıt sayfası
├── login.php              # Giriş sayfası
├── logout.php             # Çıkış işlemi
├── dashboard.php          # Kontrol paneli
├── transactions.php       # İşlem yönetimi
├── categories.php         # Kategori yönetimi
└── reports.php            # Raporlar ve grafikler
```

## Güvenlik Özellikleri

- ✅ Prepared Statements ile SQL Injection koruması
- ✅ Password hashing ile güvenli parola saklama
- ✅ XSS koruması için output sanitization
- ✅ Session yönetimi
- ✅ CSRF koruması için form validasyonu

## Varsayılan Kategoriler

Her yeni kullanıcı için otomatik olarak şu kategoriler oluşturulur:

**Gelir:**
- Maaş
- Yatırım
- Diğer Gelir

**Gider:**
- Yemek
- Ulaşım
- Faturalar
- Alışveriş
- Eğlence
- Diğer Gider

## Gereksinimler

- PHP 7.4 veya üzeri (PDO_SQLSRV extension ile)
- Microsoft SQL Server 2016 veya üzeri / SQL Server Express
- Web sunucusu (IIS/Apache)
- Windows işletim sistemi (Windows Authentication için)
- Modern web tarayıcı

## Sorun Giderme

### Veritabanı Bağlantı Hatası
- `includes/config.php` dosyasındaki SQL Server instance adını kontrol edin (localhost veya localhost\SQLEXPRESS)
- SQL Server servisinin çalıştığından emin olun
- Windows Authentication izinlerini kontrol edin

### "could not find driver" Hatası
- PDO_SQLSRV extension'ın yüklü olduğundan emin olun
- `php.ini` dosyasını kontrol edin
- Web sunucusunu yeniden başlatın

### Trigger Çalışmıyor
- SQL Server Management Studio'da trigger'ı kontrol edin:
  ```sql
  SELECT * FROM sys.triggers WHERE name = 'trg_after_user_insert';
  ```

### Session Hataları
- PHP'de session desteğinin aktif olduğundan emin olun
- Sunucunun session klasörüne yazma izni olduğunu kontrol edin

### CSS/JS Yüklenmiyor
- Dosya yollarının doğru olduğunu kontrol edin
- CDN bağlantılarının çalıştığından emin olun

## Geliştirme İçin Notlar

- Geliştirme ortamında `display_errors` açık
- Canlı ortamda `config.php` içindeki hata ayıklama ayarlarını kapatın:
  ```php
  error_reporting(0);
  ini_set('display_errors', 0);
  ```
- HTTPS kullanıyorsanız `session.cookie_secure` değerini 1 yapın

## Lisans

Bu proje eğitim amaçlı geliştirilmiştir.

## İletişim

Sorularınız için GitHub Issues kullanabilirsiniz.
