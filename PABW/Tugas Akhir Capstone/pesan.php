<?php
require __DIR__ . '/config/database.php';

$errors = [];
$nama = $hp = $email = $tanggal = $catatan = '';
$tiket = 1;
$playground = $kostum = $mobil = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = trim($_POST['nama_pemesan'] ?? '');
    $hp         = trim($_POST['no_hp'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $tanggal    = $_POST['tanggal_kunjungan'] ?? '';
    $catatan    = trim($_POST['catatan'] ?? '');
    $tiket      = (int) ($_POST['jumlah_tiket'] ?? 1);
    $playground = (int) ($_POST['playground'] ?? 0);
    $kostum     = (int) ($_POST['kostum'] ?? 0);
    $mobil      = (int) ($_POST['mobil'] ?? 0);

    if ($nama === '') {
        $errors[] = 'Nama pemesan wajib diisi.';
    }

    if (!preg_match('/^[0-9+\- ]{8,20}$/', $hp)) {
        $errors[] = 'Nomor HP harus 8–20 karakter angka.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    $dt = DateTime::createFromFormat('Y-m-d', $tanggal);
    if (!$dt || $dt->format('Y-m-d') !== $tanggal || $tanggal < date('Y-m-d')) {
        $errors[] = 'Tanggal kunjungan tidak valid atau sudah lewat.';
    }

    if (
        $tiket < 1 || $tiket > 100 ||
        min($playground, $kostum, $mobil) < 0 ||
        max($playground, $kostum, $mobil) > 100
    ) {
        $errors[] = 'Jumlah tiket/aktivitas harus antara 0–100 (tiket minimal 1).';
    }

    if (!$errors) {
        $jenis = (date('N', strtotime($tanggal)) >= 6) ? 'weekend' : 'weekday';
        $harga = ($jenis === 'weekend') ? 30000 : 25000;
        $total = ($tiket * $harga)
               + ($playground * 20000)
               + ($kostum * 30000)
               + ($mobil * 10000);
        $kode  = 'WKD' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));

        $stmt = $conn->prepare(
            'INSERT INTO pemesanan (
                kode_pesanan, nama_pemesan, no_hp, email, tanggal_kunjungan,
                jenis_tiket, jumlah_tiket, playground, kostum, mobil,
                harga_tiket, total_harga, catatan
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'ssssssiiiiiis',
            $kode,
            $nama,
            $hp,
            $email,
            $tanggal,
            $jenis,
            $tiket,
            $playground,
            $kostum,
            $mobil,
            $harga,
            $total,
            $catatan
        );
        $stmt->execute();

        header('Location: sukses.php?kode=' . urlencode($kode));
        exit;
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesan Tiket | Wisata Keliling Dunia</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header class="top">
        <strong>✈ Wisata Keliling Dunia</strong>
        <nav>
            <a href="index.html">Beranda</a>
            <a href="daftar_pesanan.php">Daftar Pesanan</a>
        </nav>
    </header>

    <main class="wrap">
        <section class="panel">
            <p class="muted">FORM PEMESANAN TIKET</p>
            <h1>Rencanakan Liburanmu 🌿</h1>
            <p class="muted">Isi data berikut. Harga tiket otomatis mengikuti hari kunjungan.</p>

            <?php if ($errors): ?>
                <div class="notice">
                    <?php foreach ($errors as $er): ?>
                        <div><?= e($er) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" class="grid">
                <label class="field">
                    Nama pemesan
                    <input name="nama_pemesan" required maxlength="100" value="<?= e($nama) ?>">
                </label>

                <label class="field">
                    Nomor HP / WhatsApp
                    <input name="no_hp" required value="<?= e($hp) ?>" placeholder="08xxxxxxxxxx">
                </label>

                <label class="field">
                    Email (opsional)
                    <input type="email" name="email" value="<?= e($email) ?>">
                </label>

                <label class="field">
                    Tanggal kunjungan
                    <input type="date" name="tanggal_kunjungan" min="<?= date('Y-m-d') ?>" required value="<?= e($tanggal) ?>">
                </label>

                <label class="field">
                    Jumlah tiket masuk
                    <input type="number" name="jumlah_tiket" min="1" max="100" value="<?= e($tiket) ?>" required>
                </label>

                <label class="field">
                    Playground (Rp20.000/orang)
                    <input type="number" name="playground" min="0" max="100" value="<?= e($playground) ?>">
                </label>

                <label class="field">
                    Sewa kostum (Rp30.000/unit)
                    <input type="number" name="kostum" min="0" max="100" value="<?= e($kostum) ?>">
                </label>

                <label class="field">
                    Mobil-mobilan (Rp10.000/unit)
                    <input type="number" name="mobil" min="0" max="100" value="<?= e($mobil) ?>">
                </label>

                <label class="field full">
                    Catatan tambahan
                    <textarea name="catatan"><?= e($catatan) ?></textarea>
                </label>

                <div class="field full">
                    <p class="notice">
                        Weekday Rp25.000/orang · Weekend Rp30.000/orang. Total akhir dihitung dan disimpan oleh server.
                    </p>
                    <div class="actions">
                        <button class="btn" type="submit">Simpan Pemesanan</button>
                        <a class="btn light" href="index.html#paket">Kembali</a>
                    </div>
                </div>
            </form>
        </section>
    </main>
</body>
</html>