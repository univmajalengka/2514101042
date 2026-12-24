<?php
require __DIR__ . '/config/database.php';

$q      = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';

$sql    = 'SELECT * FROM pemesanan WHERE 1=1';
$types  = '';
$params = [];

if ($q !== '') {
    $sql   .= ' AND (nama_pemesan LIKE ? OR kode_pesanan LIKE ? OR no_hp LIKE ?)';
    $like   = "%$q%";
    $types .= 'sss';
    array_push($params, $like, $like, $like);
}

if (in_array($status, ['Menunggu', 'Dikonfirmasi', 'Dibatalkan'], true)) {
    $sql     .= ' AND status=?';
    $types   .= 's';
    $params[] = $status;
}

$sql .= ' ORDER BY created_at DESC';

$stmt = $conn->prepare($sql);
if ($types) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$rows = $stmt->get_result();

$count = $conn->query('SELECT COUNT(*) total FROM pemesanan')->fetch_assoc()['total'];
$sum   = $conn->query("SELECT COALESCE(SUM(total_harga),0) total FROM pemesanan WHERE status='Dikonfirmasi'")->fetch_assoc()['total'];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar Pesanan</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header class="top">
        <strong>🌿 Kelola Pesanan Wisata</strong>
        <nav>
            <a href="index.html">Beranda</a>
            <a href="pesan.php">+ Pesanan Baru</a>
        </nav>
    </header>

    <main class="wrap">
        <h1>Daftar Pesanan</h1>
        <p class="muted">Kelola data pemesanan tiket Wisata Keliling Dunia.</p>

        <div class="stats">
            <div class="stat">Total pesanan<strong><?= e($count) ?></strong></div>
            <div class="stat">Pendapatan terkonfirmasi<strong><?= rupiah($sum) ?></strong></div>
        </div>

        <section class="panel">
            <form class="actions" method="get">
                <input style="max-width:330px" name="q" placeholder="Cari nama, kode, nomor HP" value="<?= e($q) ?>">
                <select name="status" style="max-width:200px">
                    <option value="">Semua status</option>
                    <?php foreach (['Menunggu', 'Dikonfirmasi', 'Dibatalkan'] as $st): ?>
                        <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="btn">Cari</button>
                <a class="btn light" href="daftar_pesanan.php">Reset</a>
            </form>
        </section>

        <section class="panel">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode / Pemesan</th>
                            <th>Tanggal</th>
                            <th>Tiket</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($rows->num_rows === 0): ?>
                            <tr>
                                <td colspan="6">Belum ada pesanan yang cocok.</td>
                            </tr>
                        <?php endif; ?>

                        <?php while ($r = $rows->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <strong><?= e($r['kode_pesanan']) ?></strong><br>
                                    <?= e($r['nama_pemesan']) ?><br>
                                    <small><?= e($r['no_hp']) ?></small>
                                </td>
                                <td>
                                    <?= e($r['tanggal_kunjungan']) ?><br>
                                    <small><?= e(ucfirst($r['jenis_tiket'])) ?></small>
                                </td>
                                <td><?= e($r['jumlah_tiket']) ?> tiket</td>
                                <td><strong><?= rupiah($r['total_harga']) ?></strong></td>
                                <td><span class="pill"><?= e($r['status']) ?></span></td>
                                <td>
                                    <div class="actions">
                                        <a class="btn" href="detail_pesanan.php?id=<?= (int) $r['id'] ?>">Detail</a>
                                        <a class="btn light" href="edit_pesanan.php?id=<?= (int) $r['id'] ?>">Edit</a>
                                        <form method="post" action="hapus_pesanan.php" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                            <button class="btn pink">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>