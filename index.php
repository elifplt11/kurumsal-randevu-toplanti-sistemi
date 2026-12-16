<?php
require_once 'config/db.php';
require_once 'includes/ReservationService.php';

$service = new ReservationService($pdo);
$alert = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $alert = $service->createReservation($_POST);
}

if (isset($_GET['cancel_id'])) {
    $service->cancelReservation((int)$_GET['cancel_id']);
    header("Location: index.php");
    exit;
}

$odalar = $service->getAllRooms();
$rezervasyonlar = $service->getUpcomingReservations();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kurumsal Randevu ve Toplantı Sistemi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Kurumsal Toplantı Odası Rezervasyon Sistemi</h2>

    <?php if ($alert): ?>
        <div class="alert alert-<?= $alert['success'] ? 'success' : 'danger' ?>">
            <?= $alert['message'] ?>
        </div>
    <?php endif; ?>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">Yeni Toplantı Planla</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <input type="hidden" name="action" value="create">
                <div class="col-md-4">
                    <label class="form-label">Toplantı Odası</label>
                    <select name="oda_id" class="form-select" required>
                        <?php foreach ($odalar as $oda): ?>
                            <option value="<?= $oda['oda_id'] ?>">
                                <?= $oda['oda_adi'] ?> (<?= $oda['kapasite'] ?> Kişilik - <?= $oda['kat_bilgisi'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Düzenleyen Personel</label>
                    <input type="text" name="duzenleyen_ad" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Departman</label>
                    <input type="text" name="departman" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Toplantı Konusu</label>
                    <input type="text" name="toplanti_konusu" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tarih</label>
                    <input type="date" name="tarih" class="form-control" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Başlangıç</label>
                    <input type="time" name="baslangic_saati" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Bitiş</label>
                    <input type="time" name="bitis_saati" class="form-control" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success">Rezervasyon Oluştur</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">Planlanan Toplantılar</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Oda</th>
                        <th>Konu</th>
                        <th>Düzenleyen / Departman</th>
                        <th>Tarih</th>
                        <th>Saat Aralığı</th>
                        <th>İşlem</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rezervasyonlar as $rez): ?>
                        <tr>
                            <td><strong><?= $rez['oda_adi'] ?></strong><br><small class="text-muted"><?= $rez['kat_bilgisi'] ?></small></td>
                            <td><?= $rez['toplanti_konusu'] ?></td>
                            <td><?= $rez['duzenleyen_ad'] ?> (<?= $rez['departman'] ?>)</td>
                            <td><?= $rez['tarih'] ?></td>
                            <td><?= substr($rez['baslangic_saati'], 0, 5) ?> - <?= substr($rez['bitis_saati'], 0, 5) ?></td>
                            <td>
                                <a href="?cancel_id=<?= $rez['rezervasyon_id'] ?>" class="btn btn-outline-danger btn-sm">İptal Et</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
