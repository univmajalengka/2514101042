<?php
require __DIR__ . '/config/database.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $conn->prepare('SELECT * FROM pemesanan WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$r = $stmt->get_result()->fetch_assoc();

if (!$r) {
    exit('Pesanan tidak ditemukan.');
}

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = trim($_POST['nama_pemesan'] ?? '');
    $hp      = trim($_POST['no_hp'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $tanggal = $_POST['tanggal_kunjungan'] ?? '';
    $tiket   = (int) ($_POST['jumlah_tiket'] ?? 0);
    $play    = (int) ($_POST['playground'] ?? 0);
    $kostum  = (int) ($_POST['kostum'] ?? 0);
    $mobil   = (int) ($_POST['mobil'] ?? 0);
    $status  = $_POST['status'] ?? 'Menunggu';
    $catatan = trim($_POST['catatan'] ?? '');

    if (
        $nama === '' ||
        $hp === '' ||
        !$tanggal ||
        $tiket < 1 ||
        min($play, $kostum, $mobil) < 0 ||
        !in_array($status, ['Menunggu', 'Dikonfirmasi', 'Dibatalkan'], true)
    ) {
        $err = 'Periksa kembali data yang wajib diisi.';
    } else {
        $jenis = (date('N', strtotime($tanggal)) >= 6) ? 'weekend' : 'weekday';
        $harga = ($jenis === 'weekend') ? 30000 : 25000;
        $total = ($tiket * $harga)
               + ($play * 20000)
               + ($kostum * 30000)
               + ($mobil * 10000);

        $u = $conn->prepare(
            'UPDATE pemesanan SET
                nama_pemesan = ?,
                no_hp = ?,
                email = ?,
                tanggal_kunjungan = ?,
                jenis_tiket = ?,
                jumlah_tiket = ?,
                playground = ?,
                kostum = ?,
                mobil = ?,
                harga_tiket = ?,
                total_harga = ?,
                catatan = ?,
                status = ?
             WHERE id = ?'
        );
        $u->bind_param(
            'sssssiiiiiissi',
            $nama,
            $hp,
            $email,
            $tanggal,
            $jenis,
            $tiket,
            $play,
            $kostum,
            $mobil,
            $harga,
            $total,
            $catatan,
            $status,
            $id
        );
        $u->execute();

        header('Location: detail_pesanan.php?id=' . $id);
        exit;
    }
}

$selectedStatus = $_POST['status'] ?? $r['status'];
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Pesanan</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header class="top">
        <strong>Edit Pesanan</strong>
        <a href="daftar_pesanan.php">← Daftar Pesanan</a>
    </header>

    <main class="wrap">
        <section class="panel">
            <h1>Ubah Data <?= e($r['kode_pesanan']) ?></h1>

            <?php if ($err): ?>
                <div class="notice"><?= e($err) ?></div>
            <?php endif; ?>

            <form method="post" class="grid">
                <input type="hidden" name="id" value="<?= $id ?>">

                <label class="field">
                    Nama pemesan
                    <input name="nama_pemesan" required value="<?= e($_POST['nama_pemesan'] ?? $r['nama_pemesan']) ?>">
                </label>

                <label class="field">
                    Nomor HP
                    <input name="no_hp" required value="<?= e($_POST['no_hp'] ?? $r['no_hp']) ?>">
                </label>

                <label class="field">
                    Email
                    <input type="email" name="email" value="<?= e($_POST['email'] ?? $r['email']) ?>">
                </label>

                <label class="field">
                    Tanggal kunjungan
                    <input type="date" name="tanggal_kunjungan" required value="<?= e($_POST['tanggal_kunjungan'] ?? $r['tanggal_kunjungan']) ?>">
                </label>

                <label class="field">
                    Jumlah tiket
                    <input type="number" min="1" max="100" name="jumlah_tiket" value="<?= e($_POST['jumlah_tiket'] ?? $r['jumlah_tiket']) ?>">
                </label>

                <label class="field">
                    Playground
                    <input type="number" min="0" name="playground" value="<?= e($_POST['playground'] ?? $r['playground']) ?>">
                </label>

                <label class="field">
                    Sewa kostum
                    <input type="number" min="0" name="kostum" value="<?= e($_POST['kostum'] ?? $r['kostum']) ?>">
                </label>

                <label class="field">
                    Mobil-mobilan
                    <input type="number" min="0" name="mobil" value="<?= e($_POST['mobil'] ?? $r['mobil']) ?>">
                </label>

                <label class="field">
                    Status
                    <select name="status">
                        <?php foreach (['Menunggu', 'Dikonfirmasi', 'Dibatalkan'] as $st): ?>
                            <option value="<?= e($st) ?>" <?= $selectedStatus === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="field full">
                    Catatan
                    <textarea name="catatan"><?= e($_POST['catatan'] ?? $r['catatan']) ?></textarea>
                </label>

                <div class="field full actions">
                    <button class="btn">Simpan Perubahan</button>
                    <a class="btn light" href="detail_pesanan.php?id=<?= $id ?>">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>