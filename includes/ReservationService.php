<?php
class ReservationService {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAllRooms(): array {
        $stmt = $this->pdo->query("SELECT * FROM toplanti_odalari ORDER BY kapasite DESC");
        return $stmt->fetchAll();
    }

    public function hasConflict(int $odaId, string $tarih, string $baslangic, string $bitis): bool {
        $sql = "SELECT COUNT(*) FROM rezervasyonlar 
                WHERE oda_id = :oda_id 
                  AND tarih = :tarih 
                  AND (:baslangic < bitis_saati AND :bitis > baslangic_saati)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':oda_id' => $odaId,
            ':tarih' => $tarih,
            ':baslangic' => $baslangic,
            ':bitis' => $bitis
        ]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function createReservation(array $data): array {
        if ($data['baslangic_saati'] >= $data['bitis_saati']) {
            return ['success' => false, 'message' => 'Bitiş saati başlangıç saatinden sonra olmalıdır.'];
        }

        if ($this->hasConflict((int)$data['oda_id'], $data['tarih'], $data['baslangic_saati'], $data['bitis_saati'])) {
            return ['success' => false, 'message' => 'Seçilen oda bu tarih ve saat aralığında dolu!'];
        }

        $sql = "INSERT INTO rezervasyonlar (oda_id, duzenleyen_ad, departman, toplanti_konusu, tarih, baslangic_saati, bitis_saati)
                VALUES (:oda_id, :duzenleyen_ad, :departman, :toplanti_konusu, :tarih, :baslangic_saati, :bitis_saati)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':oda_id' => $data['oda_id'],
            ':duzenleyen_ad' => htmlspecialchars(trim($data['duzenleyen_ad'])),
            ':departman' => htmlspecialchars(trim($data['departman'])),
            ':toplanti_konusu' => htmlspecialchars(trim($data['toplanti_konusu'])),
            ':tarih' => $data['tarih'],
            ':baslangic_saati' => $data['baslangic_saati'],
            ':bitis_saati' => $data['bitis_saati']
        ]);

        return ['success' => true, 'message' => 'Toplantı odası rezervasyonu başarıyla oluşturuldu.'];
    }

    public function getUpcomingReservations(): array {
        $sql = "SELECT r.*, o.oda_adi, o.kat_bilgisi 
                FROM rezervasyonlar r 
                JOIN toplanti_odalari o ON r.oda_id = o.oda_id 
                WHERE r.tarih >= CURDATE() 
                ORDER BY r.tarih ASC, r.baslangic_saati ASC";
        return $this->pdo->query($sql)->fetchAll();
    }

    public function cancelReservation(int $id): void {
        $stmt = $this->pdo->prepare("DELETE FROM rezervasyonlar WHERE rezervasyon_id = :id");
        $stmt->execute([':id' => $id]);
    }
}
?>
