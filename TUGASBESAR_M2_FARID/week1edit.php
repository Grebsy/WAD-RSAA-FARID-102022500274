<?php
require_once 'koneksi.php';

$id = null;
$m = ["kode" => "", "jenis" => "", "merek" => "", "kapasitas" => "", "status" => "Siap Gunakan"];

// Cek apakah ada parameter ID untuk mode Edit
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM mesin WHERE id = ?");
    $stmt->execute([$id]);
    $m = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$m) {
        header("Location: week1data.php");
        exit;
    }
}

// Proses Submit Form (Tambah atau Update ke Database)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = $_POST['kode_mesin'];
    $jenis = $_POST['jenis_mesin'];
    $merek = $_POST['merek'];
    $kapasitas = $_POST['kapasitas'];
    $status = $_POST['status'];
    $targetId = $_POST['id'];

    if ($targetId !== "") {
        // Query Update Data Lama
        $stmt = $pdo->prepare("UPDATE mesin SET kode = ?, jenis = ?, merek = ?, kapasitas = ?, status = ? WHERE id = ?");
        $stmt->execute([$kode, $jenis, $merek, $kapasitas, $status, $targetId]);
    } else {
        // Query Insert Data Baru
        $stmt = $pdo->prepare("INSERT INTO mesin (kode, jenis, merek, kapasitas, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$kode, $jenis, $merek, $kapasitas, $status]);
    }

    header("Location: week1data.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $id !== null ? "Edit Mesin" : "Tambah Mesin"; ?> - Sistem Operasional Laundry</title>
    <link rel="stylesheet" href="week1style.css">
</head>
<body>
    <header>
        <h1><?= $id !== null ? "Edit Mesin" : "Tambah Mesin"; ?></h1>
        <nav>
            <ul>
                <li><a href="week1data.php">Data Mesin</a></li>
                <li><a href="week1edit.php" class="active">Tambah Mesin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="card">
            <h2><?= $id !== null ? "Form Edit Inventaris Mesin" : "Form Tambah Inventaris Mesin"; ?></h2>
            
            <form method="POST" action="week1edit.php">
                <input type="hidden" name="id" value="<?= $id !== null ? $id : ""; ?>">

                <div class="form-group">
                    <label for="kode_mesin">Kode Mesin</label>
                    <input type="text" id="kode_mesin" name="kode_mesin" value="<?= htmlspecialchars($m['kode']); ?>" required placeholder="Contoh: MC-004">
                </div>

                <div class="form-group">
                    <label for="jenis_mesin">Jenis Mesin</label>
                    <input type="text" id="jenis_mesin" name="jenis_mesin" value="<?= htmlspecialchars($m['jenis']); ?>" required placeholder="Contoh: Mesin Cuci Top Load">
                </div>

                <div class="form-group">
                    <label for="merek">Merek</label>
                    <input type="text" id="merek" name="merek" value="<?= htmlspecialchars($m['merek']); ?>" required placeholder="Contoh: Sharp">
                </div>

                <div class="form-group">
                    <label for="kapasitas">Kapasitas (kg)</label>
                    <input type="number" step="0.1" id="kapasitas" name="kapasitas" value="<?= htmlspecialchars($m['kapasitas']); ?>" required placeholder="Contoh: 10.5">
                </div>

                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Siap Gunakan" <?= $m['status'] === 'Siap Gunakan' ? 'selected' : ''; ?>>Siap Gunakan</option>
                        <option value="Sedang Digunakan" <?= $m['status'] === 'Sedang Digunakan' ? 'selected' : ''; ?>>Sedang Digunakan</option>
                        <option value="Dalam Perawatan" <?= $m['status'] === 'Dalam Perawatan' ? 'selected' : ''; ?>>Dalam Perawatan</option>
                        <option value="Rusak" <?= $m['status'] === 'Rusak' ? 'selected' : ''; ?>>Rusak</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary"><?= $id !== null ? "Simpan Perubahan" : "Simpan Mesin"; ?></button>
                <a href="week1data.php" class="btn-delete" style="line-height: normal; display: inline-block;">Batal</a>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2026 Sistem Operasional Laundry - Individu B (Modul Mesin & Peralatan)</p>
    </footer>
</body>
</html>