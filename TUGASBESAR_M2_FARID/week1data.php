<?php
require_once 'koneksi.php';

// Proses Hapus Data berdasarkan ID
if (isset($_GET['action']) && $_GET['action'] == 'hapus' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    $stmt = $pdo->prepare("DELETE FROM mesin WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: week1data.php");
    exit;
}

// Ambil semua data dari database
$stmt = $pdo->query("SELECT * FROM mesin");
$daftar = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mesin - Sistem Operasional Laundry</title>
    <link rel="stylesheet" href="week1style.css">
</head>
<body>
    <header>
        <h1>Data Mesin & Peralatan</h1>
        <nav>
            <ul>
                <li><a href="week1data.php" class="active">Data Mesin</a></li>
                <li><a href="week1edit.php">Tambah Mesin</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="card">
            <h2>Daftar Inventaris Mesin Laundry</h2>
            <a href="week1edit.php" class="btn-primary" style="margin-bottom: 15px;">+ Tambah Mesin Baru</a>
            
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Jenis Mesin</th>
                        <th>Merek</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($daftar)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data mesin di database.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($daftar as $m): ?>
                            <?php 
                                $badgeClass = "badge-success";
                                if ($m['status'] === "Dalam Perawatan" || $m['status'] === "Sedang Digunakan") $badgeClass = "badge-warning";
                                if ($m['status'] === "Rusak" || $m['status'] === "Rusak / Non-Aktif") $badgeClass = "badge-danger";
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($m['kode']); ?></td>
                                <td><?= htmlspecialchars($m['jenis']); ?></td>
                                <td><?= htmlspecialchars($m['merek']); ?></td>
                                <td><?= htmlspecialchars($m['kapasitas']); ?> kg</td>
                                <td><span class="badge <?= $badgeClass; ?>"><?= htmlspecialchars($m['status']); ?></span></td>
                                <td>
                                    <a href="week1edit.php?id=<?= $m['id']; ?>" class="btn-edit">Edit</a>
                                    <a href="week1data.php?action=hapus&id=<?= $m['id']; ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data mesin ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <p>2026 Sistem Operasional Laundry - Individu B (Modul Mesin & Peralatan)</p>
    </footer>
</body>
</html>