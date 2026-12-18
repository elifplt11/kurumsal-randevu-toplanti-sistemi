# Kurumsal Randevu ve Toplantı Sistemi

> Şirket içi toplantı odalarının kapasite ve donanım bilgilerine göre rezerve edilmesini sağlayan, aynı oda ve saat aralığı için çakışan (double-booking) rezervasyonları otomatik engelleyen PHP & MySQL tabanlı kurumsal yönetim uygulaması.

---

## Temel Yetenekler

| Özellik | Açıklama |
| :--- | :--- |
| **Çakışma Kontrolü (Conflict Detection)** | Seçilen toplantı odası, tarih ve saat aralığında mevcut bir rezervasyon olup olmadığını sorgulayarak çift rezervasyonu engeller. |
| **Toplantı Odası Yönetimi** | Salon kapasitesi, projeksiyon/video konferans donanımı ve kat bilgilerine göre oda filtreleme ve listeleme imkânı sunar. |
| **Güvenli Veritabanı İşlemleri** | PHP PDO (PHP Data Objects) ve hazırlıklı ifadeler (Prepared Statements) ile güvenli CRUD işlemleri gerçekleştirir. |
| **Günlük Ajanda Görünümü** | Departman ve personel bazlı aktif toplantı takvimini gösterir ve iptal yönetimi sağlar. |

---

## Kullanılan Teknolojiler
- **Backend:** PHP 8.1+ (PDO)
- **Veritabanı:** MySQL / MariaDB
- **Arayüz:** HTML5, CSS3, Bootstrap 5
- **Yerel Sunucu:** Apache (XAMPP / WAMP / Laragon)

---

## Mimari ve Dosya Düzeni
```text
kurumsal-randevu-toplanti-sistemi/
├── config/
│   └── db.php              # PDO MySQL veritabanı bağlantı ayarları
├── sql/
│   └── schema.sql          # Toplantı odaları ve rezervasyon tabloları
├── index.php               # Günlük ajanda görünümü ve aktif rezervasyon listesi
├── oda_listesi.php         # Kapasite ve donanım filtreli oda yönetimi ekranı
├── rezervasyon_ekle.php    # Çakışma kontrollü yeni toplantı rezervasyon formu
└── README.md               # Proje dokümantasyonu
