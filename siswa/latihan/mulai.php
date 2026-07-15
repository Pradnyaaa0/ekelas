<?php
include '../../includes/auth.php';
include '../../includes/header.php';
require_once '../../config/database.php';

$kursus_id = $_GET['kursus_id'] ?? 1;

// Ambil kursus
$stmt = $conn->prepare("SELECT * FROM kursus WHERE id = ?");
$stmt->execute([$kursus_id]);
$kursus = $stmt->fetch();

if (!$kursus) {
    echo "<div class='alert alert-danger'>Kursus tidak ditemukan.</div>";
    exit;
}

// Ambil soal dari database
$stmt = $conn->prepare("SELECT * FROM soal WHERE kursus_id = ?");
$stmt->execute([$kursus_id]);
$soal_list = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Latihan: <?= htmlspecialchars($kursus['judul']) ?></h1>
            </div>

            <?php if (empty($soal_list)): ?>
                <div class="alert alert-warning">Belum ada soal untuk kursus ini.</div>
            <?php else: ?>
                <form action="hasil.php" method="POST">
                    <input type="hidden" name="kursus_id" value="<?= $kursus_id ?>">

                    <?php $no = 1; foreach ($soal_list as $soal): ?>
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Soal <?= $no++ ?></h5>
                            </div>
                            <div class="card-body">
                                <p><?= htmlspecialchars($soal['pertanyaan']) ?></p>
                                <?php foreach (['a', 'b', 'c', 'd'] as $opsi): ?>
                                    <?php $value = strtoupper($opsi); ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="jawaban[<?= $soal['id'] ?>]" id="soal<?= $soal['id'] . $opsi ?>" value="<?= $value ?>" required>
                                        <label class="form-check-label" for="soal<?= $soal['id'] . $opsi ?>">
                                            <?= htmlspecialchars($soal["opsi_$opsi"]) ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="text-center mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane me-2"></i> Kirim Jawaban
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </main>
    </div>
</div>
