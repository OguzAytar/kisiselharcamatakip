# Kişisel Harcama Takip - Modern Frontend/Backend Yapısı

## 🎯 Proje Yapısı

Bu proje **Frontend/Backend ayrımı** ile modern bir mimaride geliştirilmiştir.

```
kisiselharcamatakip/
├── public/                    # Frontend (Statik HTML/CSS/JS)
│   ├── index.html            # Ana sayfa (yönlendirme)
│   ├── login.html            # Giriş sayfası
│   ├── register.html         # Kayıt sayfası
│   ├── dashboard.html        # Dashboard
│   ├── transactions.html     # İşlemler (TODO)
│   ├── categories.html       # Kategoriler (TODO)
│   ├── reports.html          # Raporlar (TODO)
│   └── assets/
│       ├── css/
│       │   └── main.css      # Ana stil dosyası
│       ├── js/
│       │   ├── api.js        # API istemcisi
│       │   ├── auth.js       # Kimlik doğrulama
│       │   ├── components.js # Yardımcı fonksiyonlar
│       │   └── main.js       # Ana JS dosyası
│       └── images/
│
├── api/                      # Backend (REST API)
│   ├── includes/
│   │   ├── config.php        # Veritabanı ayarları
│   │   └── functions.php     # Yardımcı fonksiyonlar
│   ├── auth/
│   │   ├── login.php         # POST /api/auth/login.php
│   │   ├── register.php      # POST /api/auth/register.php
│   │   ├── logout.php        # POST /api/auth/logout.php
│   │   └── me.php            # GET  /api/auth/me.php
│   ├── transactions/
│   │   ├── list.php          # GET    /api/transactions/list.php
│   │   ├── create.php        # POST   /api/transactions/create.php
│   │   └── delete.php        # DELETE /api/transactions/delete.php?id=X
│   ├── categories/
│   │   ├── list.php          # GET    /api/categories/list.php
│   │   ├── create.php        # POST   /api/categories/create.php
│   │   └── delete.php        # DELETE /api/categories/delete.php?id=X
│   └── reports/
│       ├── dashboard.php     # GET /api/reports/dashboard.php
│       └── monthly.php       # GET /api/reports/monthly.php?year=2025&month=12
│
└── database.sql              # MSSQL veritabanı şeması
```

## 🚀 Özellikler

### Frontend
- ✅ Tamamen statik HTML sayfaları
- ✅ Modern JavaScript (ES6+)
- ✅ Bootstrap 5.3 responsive tasarım
- ✅ Chart.js ile grafikler
- ✅ AJAX ile dinamik veri yükleme
- ✅ Token-based authentication
- ✅ LocalStorage ile oturum yönetimi

### Backend
- ✅ RESTful API mimarisi
- ✅ JSON request/response
- ✅ CORS desteği
- ✅ Session-based authentication
- ✅ MSSQL Windows Authentication
- ✅ PDO ile güvenli veritabanı işlemleri
- ✅ Input validation ve sanitization

## 📋 Kurulum

### 1. Gereksinimler
- PHP 7.4+ (PDO_SQLSRV extension)
- Microsoft SQL Server 2016+ / SQL Server Express
- IIS veya Apache web sunucusu
- Modern web tarayıcı

### 2. Veritabanı Kurulumu
SQL Server Management Studio'da `database.sql` dosyasını çalıştırın:
```sql
-- database.sql içeriğini SSMS'de çalıştırın
```

### 3. API Yapılandırması
`api/includes/config.php` dosyasını kontrol edin:
```php
define('DB_HOST', 'localhost'); // veya 'localhost\SQLEXPRESS'
define('DB_NAME', 'kisisel_harcama_takip');
// Windows Authentication kullanılıyor
```

### 4. Web Sunucusu Ayarları

#### IIS
1. Projeyi `C:\inetpub\wwwroot\kisiselharcamatakip\` klasörüne kopyalayın
2. IIS Manager'da yeni bir site oluşturun
3. Physical path: proje klasörü
4. Tarayıcıda açın: `http://localhost/public/`

#### Apache
1. Projeyi `C:\xampp\htdocs\kisiselharcamatakip\` klasörüne kopyalayın
2. Tarayıcıda açın: `http://localhost/kisiselharcamatakip/public/`

## 🔐 API Kullanımı

### Authentication

#### Login
```http
POST /api/auth/login.php
Content-Type: application/json

{
  "email": "user@example.com",
  "parola": "123456"
}
```

Response:
```json
{
  "success": true,
  "message": "Giriş başarılı",
  "data": {
    "token": "session_id_here",
    "user": {
      "id": 1,
      "ad": "Ahmet",
      "soyad": "Yılmaz",
      "email": "user@example.com"
    }
  }
}
```

#### Register
```http
POST /api/auth/register.php
Content-Type: application/json

{
  "ad": "Ahmet",
  "soyad": "Yılmaz",
  "email": "user@example.com",
  "parola": "123456"
}
```

### Transactions

#### List
```http
GET /api/transactions/list.php?tur=gider&limit=50
Authorization: Bearer {token}
```

#### Create
```http
POST /api/transactions/create.php
Authorization: Bearer {token}
Content-Type: application/json

{
  "kategori_id": 1,
  "tur": "gider",
  "tutar": 150.50,
  "tarih": "2025-12-13",
  "aciklama": "Market alışverişi"
}
```

#### Delete
```http
DELETE /api/transactions/delete.php?id=1
Authorization: Bearer {token}
```

### Categories

#### List
```http
GET /api/categories/list.php
Authorization: Bearer {token}
```

#### Create
```http
POST /api/categories/create.php
Authorization: Bearer {token}
Content-Type: application/json

{
  "kategori_adi": "Kırtasiye",
  "tur": "gider",
  "renk": "#e83e8c"
}
```

### Reports

#### Dashboard
```http
GET /api/reports/dashboard.php
Authorization: Bearer {token}
```

#### Monthly Report
```http
GET /api/reports/monthly.php?year=2025&month=12
Authorization: Bearer {token}
```

## 💻 Frontend JavaScript Kullanımı

### API İstemcisi
```javascript
// Login
const response = await API.post('/auth/login.php', {
  email: 'user@example.com',
  parola: '123456'
});

// İşlemleri listele
const data = await API.get('/transactions/list.php', { tur: 'gider' });

// Yeni işlem ekle
const result = await API.post('/transactions/create.php', {
  kategori_id: 1,
  tur: 'gider',
  tutar: 150.50,
  tarih: '2025-12-13'
});
```

### Yardımcı Fonksiyonlar
```javascript
// Para formatı
formatCurrency(1500.50); // "₺1.500,50"

// Tarih formatı
formatDate('2025-12-13'); // "13 Aralık 2025"

// Alert göster
showAlert('İşlem başarılı!', 'success');
```

## 🔧 Geliştirme

### TODO: Eksik Sayfalar
- [ ] transactions.html - İşlemler listesi ve yönetimi
- [ ] categories.html - Kategori yönetimi
- [ ] reports.html - Detaylı raporlar ve grafikler

### Önerilen Geliştirmeler
- [ ] Profil sayfası
- [ ] Parola değiştirme
- [ ] Excel export
- [ ] Bütçe hedefleri
- [ ] Hatırlatmalar
- [ ] Dark mode

## 🐛 Sorun Giderme

### CORS Hatası
API'de CORS header'ları zaten ayarlı. Eğer sorun yaşıyorsanız:
```php
// api/includes/config.php
header('Access-Control-Allow-Origin: *');
```

### Token Geçersiz
LocalStorage'ı temizleyin:
```javascript
localStorage.clear();
```

### API Bağlantı Hatası
Tarayıcı konsolunda network sekmesini kontrol edin:
- API endpoint'leri doğru mu?
- MSSQL servisi çalışıyor mu?
- PHP hataları var mı?

## 📚 Ek Kaynaklar

- [Bootstrap 5 Dokümantasyonu](https://getbootstrap.com/docs/5.3/)
- [Chart.js Dokümantasyonu](https://www.chartjs.org/docs/)
- [Fetch API](https://developer.mozilla.org/en-US/docs/Web/API/Fetch_API)
- [MSSQL PHP Driver](https://docs.microsoft.com/en-us/sql/connect/php/)

## 📄 Lisans

Bu proje eğitim amaçlı geliştirilmiştir.
