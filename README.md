# Kurumsal Randevu ve Toplantı Sistemi

Şirket içi toplantı odalarının kapasite ve donanım bilgilerine göre rezerve edilmesini sağlayan, aynı oda ve saat aralığı için çakışan (double-booking) rezervasyonları veritabanı ve iş mantığı katmanında otomatik engelleyen PHP & MySQL tabanlı kurumsal yönetim uygulamasıdır.

## Özellikler
- **Çakışma Kontrolü (Conflict Detection):** Seçilen toplantı odası, tarih ve saat aralığında mevcut bir rezervasyon olup olmadığını sorgulayarak çift rezervasyonu engelleme.
- **Toplantı Odası Yönetimi:** Salon kapasitesi, projeksiyon/video konferans donanımı ve kat bilgilerine göre filtreleme.
- **Güvenli Veritabanı İşlemleri:** PHP PDO (PHP Data Objects) ve hazırlıklı ifadeler (Prepared Statements) ile güvenli CRUD işlemleri.
- **Günlük Ajanda Görünümü:** Departman ve personel bazlı aktif toplantı takvimi ve iptal yönetimi.

## Kullanılan Teknolojiler
- **Backend:** PHP 8.1+ (PDO)
- **Veritabanı:** MySQL / MariaDB
- **Arayüz:** HTML5, CSS3, Bootstrap 5
