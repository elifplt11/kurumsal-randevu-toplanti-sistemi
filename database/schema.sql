CREATE DATABASE IF NOT EXISTS kurumsal_randevu_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kurumsal_randevu_db;

CREATE TABLE toplanti_odalari (
    oda_id INT AUTO_INCREMENT PRIMARY KEY,
    oda_adi VARCHAR(100) NOT NULL,
    kapasite INT NOT NULL,
    kat_bilgisi VARCHAR(50),
    donanim VARCHAR(200)
);

CREATE TABLE rezervasyonlar (
    rezervasyon_id INT AUTO_INCREMENT PRIMARY KEY,
    oda_id INT NOT NULL,
    duzenleyen_ad VARCHAR(100) NOT NULL,
    departman VARCHAR(80) NOT NULL,
    toplanti_konusu VARCHAR(200) NOT NULL,
    tarih DATE NOT NULL,
    baslangic_saati TIME NOT NULL,
    bitis_saati TIME NOT NULL,
    olusturma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (oda_id) REFERENCES toplanti_odalari(oda_id) ON DELETE CASCADE
);

INSERT INTO toplanti_odalari (oda_adi, kapasite, kat_bilgisi, donanim) VALUES
('Anadolu Yönetim Salonu', 16, '3. Kat', '4K Akıllı Tahta, Video Konferans Sistemi'),
('Bosphorus İnovasyon Odası', 8, '2. Kat', 'Projeksiyon, Beyaz Tahta'),
('Hızlı Scrum Kabini A', 4, '1. Kat', 'LCD Ekran, HDMI Bağlantısı');

INSERT INTO rezervasyonlar (oda_id, duzenleyen_ad, departman, toplanti_konusu, tarih, baslangic_saati, bitis_saati) VALUES
(1, 'Elif Polat', 'Yazılım Geliştirme', 'Sprint Planlama Toplantısı', CURDATE(), '10:00:00', '11:30:00');
