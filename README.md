# Kişisel Harcama Takip Sistemi

Modern, güvenli ve kullanıcı dostu bir kişisel finans yönetim uygulaması.

## 🚀 Hızlı Başlangıç

### Gereksinimler
- **PHP 8.0+** (PDO_SQLSRV uzantısı ile)
- **Microsoft SQL Server 2016+** (Windows Authentication)

### Kurulum

1. **Veritabanını Oluştur**
   - SQL Server Management Studio'da `database.sql` dosyasını çalıştır
   - Veritabanı adı: `KisiselHarcamaTakip`

2. **Veritabanı Bağlantısını Yapılandır**
   - [api/includes/config.php](api/includes/config.php) dosyasını düzenle
   - Server adını güncelle (varsayılan: `localhost`)

3. **Uygulamayı Başlat**
   ```bash
   # Seçenek 1: Batch dosyası ile (Windows)
   start.bat
   
   # Seçenek 2: Manuel olarak
   php -S localhost:8000
   ```

4. **Tarayıcıda Aç**
   - http://localhost:8000 adresine git
   - Kayıt ol ve giriş yap

## 📁 Proje Yapısı

```
kisiselharcamatakip/
├── index.html              # Ana sayfa (otomatik yönlendirme)
├── login.html              # Giriş sayfası
├── register.html           # Kayıt sayfası
├── dashboard.html          # Ana panel
├── transactions.html       # İşlem yönetimi
├── categories.html         # Kategori yönetimi
├── reports.html            # Raporlar ve analizler
├── database.sql            # Veritabanı şeması
├── start.bat               # Hızlı başlatma script'i
│
├── assets/                 # Frontend kaynakları
│   ├── css/
│   │   └── main.css        # Ana stil dosyası
│   ├── js/
│   │   ├── api.js          # API istemci sınıfı
│   │   ├── auth.js         # Kimlik doğrulama
│   │   ├── components.js   # UI bileşenleri
│   │   ├── main.js         # Ana script
│   │   ├── transactions.js # İşlem yönetimi
│   │   ├── categories.js   # Kategori yönetimi
│   │   └── reports.js      # Rapor grafikleri
│   └── images/             # Görseller
│
├── api/                    # Backend REST API
│   ├── auth/               # Kimlik doğrulama endpoint'leri
│   │   ├── login.php
│   │   ├── register.php
│   │   ├── logout.php
│   │   └── me.php
│   ├── transactions/       # İşlem endpoint'leri
│   │   ├── list.php
│   │   ├── create.php
│   │   └── delete.php
│   ├── categories/         # Kategori endpoint'leri
│   │   ├── list.php
│   │   ├── create.php
│   │   └── delete.php
│   ├── reports/            # Rapor endpoint'leri
│   │   ├── dashboard.php
│   │   └── monthly.php
│   └── includes/           # Paylaşılan dosyalar
│       ├── config.php      # Veritabanı bağlantısı
│       └── functions.php   # Yardımcı fonksiyonlar
│
├── docs/                   # Detaylı dokümantasyon
│   ├── LOCALHOST_KURULUM.md
│   ├── HIZLI_BASLANGIC.md
│   ├── API_README.md
│   └── ...
│
└── .vscode/                # VSCode yapılandırması
    └── launch.json         # Debug ayarları
```

## ✨ Özellikler

### 💰 Gelir/Gider Yönetimi
- Hızlı işlem ekleme/silme
- Kategori bazlı organize etme
- Tarih ve tutar filtreleme
- Not ekleme

### 📊 Raporlar ve Analizler
- Aylık gelir/gider özeti
- Kategori bazlı dağılım grafikleri
- 12 aylık trend analizi
- Net kar/zarar hesaplama

### 🎨 Kategoriler
- Gelir ve gider kategorileri
- Renk kodlama sistemi
- Özelleştirilebilir kategoriler
- Varsayılan kategoriler (ilk kayıtta otomatik)

### 🔐 Güvenlik
- Güvenli şifre hash'leme (password_hash)
- Session tabanlı kimlik doğrulama
- SQL Injection koruması (PDO prepared statements)
- XSS koruması

### 📱 Kullanıcı Deneyimi
- Responsive tasarım (Bootstrap 5.3)
- Modern ve temiz arayüz
- Gerçek zamanlı form validasyonu
- Toast bildirimler

## 🛠️ Teknolojiler

### Backend
- **PHP 8.x** - Server-side runtime
- **PDO_SQLSRV** - MSSQL veritabanı bağlantısı
- **REST API** - Frontend/Backend ayrımı

### Database
- **Microsoft SQL Server** - Ana veritabanı
- **Windows Authentication** - Güvenli bağlantı
- **Triggers** - Otomatik kategori oluşturma

### Frontend
- **HTML5, CSS3, JavaScript ES6+**
- **Bootstrap 5.3** - UI framework
- **Chart.js 4.4** - Grafik kütüphanesi
- **Bootstrap Icons** - İkon seti

### Development
- **Built-in PHP Server** - Localhost geliştirme
- **VSCode** - Editor
- **Xdebug** - Debugging (opsiyonel)

## 📖 Kullanım

### Kayıt ve Giriş
1. [register.html](register.html) sayfasından kayıt ol
2. Kullanıcı adı, email ve şifre belirle
3. İlk kayıtta 9 varsayılan kategori otomatik oluşturulur

### İşlem Ekleme
1. **Dashboard** veya **İşlemler** sayfasına git
2. "Yeni İşlem" butonuna tıkla
3. Tür (Gelir/Gider), kategori, tutar ve tarih seç
4. İsteğe bağlı not ekle
5. Kaydet

### Raporları Görüntüleme
1. **Raporlar** sayfasına git
2. Yıl ve ay seç
3. Grafikleri ve özet istatistikleri incele

## 🐛 Hata Ayıklama

### VSCode ile Debug
1. F5'e bas
2. Breakpoint'ler otomatik çalışır
3. [.vscode/launch.json](.vscode/launch.json) yapılandırılmış

### Yaygın Hatalar
- **Veritabanı bağlantı hatası**: [config.php](api/includes/config.php) server adını kontrol et
- **404 hatası**: PHP built-in server'ın çalıştığından emin ol
- **API hatası**: Tarayıcı console'da detayları incele

## 📚 Detaylı Dokümantasyon

Daha fazla bilgi için [docs/](docs/) klasörüne bakın:
- [LOCALHOST_KURULUM.md](docs/LOCALHOST_KURULUM.md) - Detaylı kurulum rehberi
- [API_README.md](docs/API_README.md) - API endpoint dokümantasyonu
- [HIZLI_BASLANGIC.md](docs/HIZLI_BASLANGIC.md) - Yeni başlayanlar için

## 🤝 Katkıda Bulunma

1. Fork yapın
2. Feature branch oluşturun (`git checkout -b feature/amazing`)
3. Commit yapın (`git commit -m 'Add amazing feature'`)
4. Push edin (`git push origin feature/amazing`)
5. Pull Request açın

## 📄 Lisans

Bu proje MIT lisansı altında lisanslanmıştır.

## 👨‍💻 Geliştirici

Sorularınız için issue açabilir veya pull request gönderebilirsiniz.

---

**Not**: Bu uygulama localhost geliştirme ortamı için tasarlanmıştır. Production kullanımı için ek güvenlik önlemleri alınmalıdır.
