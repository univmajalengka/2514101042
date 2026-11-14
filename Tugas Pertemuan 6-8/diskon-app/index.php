<?php
// Konfigurasi koneksi database Laragon
$host = "localhost";
$username = "root";
$password = "";
$database = "db_penjualan_diskon";

// Membuat koneksi ke MySQL
$conn = new mysqli($host, $username, $password, $database);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

/**
 * Prosedur/Fungsi untuk menghitung diskon berdasarkan total belanja
 */
function hitungDiskon($totalBelanja) {
    if ($totalBelanja >= 100000) {
        $diskon = 0.10 * $totalBelanja; // Diskon 10%
    } elseif ($totalBelanja >= 50000) {
        $diskon = 0.05 * $totalBelanja; // Diskon 5%
    } else {
        $diskon = 0; // Tidak ada diskon
    }
    return $diskon;
}

$hasilDihitung = false;
$totalBelanja = 0;
$jumlahDiskon = 0;
$persenDiskon = 0;
$totalBayar = 0;
$statusSimpan = "";

// Jika form disubmit menggunakan metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $totalBelanja = floatval(str_replace('.', '', $_POST['total_belanja']));
    
    if ($totalBelanja < 0) {
        $totalBelanja = 0;
    }

    // Memanggil fungsi hitungDiskon()
    $jumlahDiskon = hitungDiskon($totalBelanja);

    // Menentukan persentase diskon
    if ($totalBelanja >= 100000) {
        $persenDiskon = 10;
    } elseif ($totalBelanja >= 50000) {
        $persenDiskon = 5;
    }

    // Menghitung total bayar
    $totalBayar = $totalBelanja - $jumlahDiskon;

    // Menyimpan transaksi ke database MySQL
    $sql = "INSERT INTO transaksi (total_belanja, persen_diskon, jumlah_diskon, total_bayar) 
            VALUES ('$totalBelanja', '$persenDiskon', '$jumlahDiskon', '$totalBayar')";

    if ($conn->query($sql) === TRUE) {
        $statusSimpan = "Transaksi tersimpan di database";
    } else {
        $statusSimpan = "Error: " . $conn->error;
    }

    $hasilDihitung = true;
}

// Mengambil 6 riwayat transaksi terakhir dari database
$resultRiwayat = $conn->query("SELECT * FROM transaksi ORDER BY id DESC LIMIT 6");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Diskon Pintar</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --secondary: #0ea5e9;
            --bg-gradient: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 50%, #f0f9ff 100%);
            --card-bg: rgba(255, 255, 255, 0.95);
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success: #10b981;
            --danger: #f43f5e;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 16px;
        }

        /* Pada layar desktop, kunci tinggi agar muat 1 layar penuh tanpa scroll */
        @media (min-width: 860px) {
            body {
                height: 100vh;
                overflow: hidden;
            }
        }

        .dashboard-container {
            width: 100%;
            max-width: 1040px;
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: 24px;
            align-items: stretch;
        }

        .card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            padding: 26px;
            border-radius: 20px;
            box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .icon-box {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        .header-title h2 {
            font-size: 19px;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.2;
        }

        .header-title p {
            font-size: 12.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        /* Info Promo Singkat */
        .promo-pills {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .pill {
            font-size: 11px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 20px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border-color);
        }

        .pill span {
            color: var(--primary);
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #334155;
            font-size: 13px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .prefix {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-weight: 700;
            font-size: 14px;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            font-family: inherit;
            color: var(--text-main);
            background: #f8fafc;
            outline: none;
            transition: all 0.25s ease;
        }

        input[type="text"]:focus {
            background: #ffffff;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
        }

        .btn-group {
            display: flex;
            gap: 10px;
        }

        button {
            flex: 1;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            color: white;
            padding: 12px 16px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(79, 70, 229, 0.4);
        }

        .btn-reset {
            flex: 0 0 auto;
            background: #f1f5f9;
            color: #475569;
            box-shadow: none;
            border: 1px solid var(--border-color);
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            color: var(--text-main);
        }

        /* Kotak Hasil Perhitungan */
        .result-box {
            margin-top: 18px;
            background: linear-gradient(to bottom right, #f8fafc, #f1f5f9);
            border: 1px solid var(--border-color);
            border-radius: 14px;
            padding: 16px;
            animation: slideUp 0.35s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .result-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border-color);
        }

        .result-header span {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-main);
        }

        .status-tag {
            font-size: 11px;
            background: #dcfce7;
            color: #15803d;
            padding: 3px 8px;
            border-radius: 20px;
            font-weight: 600;
        }

        .result-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 13.5px;
            color: #475569;
        }

        .result-item.total {
            border-top: 2px dashed #cbd5e1;
            padding-top: 10px;
            margin-top: 8px;
            margin-bottom: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
        }

        .empty-state {
            margin-top: 18px;
            border: 2px dashed var(--border-color);
            border-radius: 14px;
            padding: 22px 16px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
        }

        .empty-state i {
            font-size: 24px;
            color: #cbd5e1;
            margin-bottom: 8px;
            display: block;
        }

        .badge {
            background: #e0e7ff;
            color: var(--primary);
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
        }

        /* Tabel Riwayat */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
            text-align: left;
            white-space: nowrap;
        }

        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            font-size: 11.5px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .card-footer {
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11.5px;
            color: var(--text-muted);
        }

        /* Responsive Breakpoint untuk Tablet & HP */
        @media (max-width: 859px) {
            body {
                align-items: flex-start;
                padding: 16px 12px;
            }
            .dashboard-container {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .card {
                padding: 20px;
                border-radius: 16px;
            }
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <!-- Kolom Kiri: Form & Hasil Perhitungan -->
    <div class="card">
        <div>
            <div class="header-title">
                <div class="icon-box">
                    <i class="fa-solid fa-cash-register"></i>
                </div>
                <div>
                    <h2>Kasir Diskon Pintar</h2>
                    <p>Hitung potongan belanja otomatis & simpan ke database</p>
                </div>
            </div>

            <!-- Keterangan Aturan Diskon -->
            <div class="promo-pills">
                <div class="pill">&ge; Rp 100rb: <span>Diskon 10%</span></div>
                <div class="pill">&ge; Rp 50rb: <span>Diskon 5%</span></div>
                <div class="pill">&lt; Rp 50rb: <span>0%</span></div>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="total_belanja">Total Belanja Pelanggan</label>
                    <div class="input-wrapper">
                        <span class="prefix">Rp</span>
                        <input type="text" id="total_belanja" name="total_belanja" inputmode="numeric" placeholder="0" required autocomplete="off" value="<?= isset($_POST['total_belanja']) ? htmlspecialchars($_POST['total_belanja']) : ''; ?>">
                    </div>
                </div>
                <div class="btn-group">
                    <button type="submit">
                        <i class="fa-solid fa-calculator"></i> Hitung & Simpan
                    </button>
                    <?php if ($hasilDihitung): ?>
                        <a href="<?= strtok($_SERVER["REQUEST_URI"], '?'); ?>" class="btn-reset" title="Reset Form">
                            <i class="fa-solid fa-rotate-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div>
            <?php if ($hasilDihitung): ?>
            <div class="result-box">
                <div class="result-header">
                    <span><i class="fa-solid fa-receipt" style="color: var(--primary);"></i> Struk Rincian</span>
                    <span class="status-tag"><i class="fa-solid fa-check"></i> <?= $statusSimpan; ?></span>
                </div>
                <div class="result-item">
                    <span>Total Belanja</span>
                    <strong>Rp <?= number_format($totalBelanja, 0, ',', '.'); ?></strong>
                </div>
                <div class="result-item">
                    <span>Potongan Diskon <span class="badge"><?= $persenDiskon; ?>%</span></span>
                    <span style="color: var(--danger); font-weight: 600;">- Rp <?= number_format($jumlahDiskon, 0, ',', '.'); ?></span>
                </div>
                <div class="result-item total">
                    <span>Total Bayar</span>
                    <span style="color: var(--success);">Rp <?= number_format($totalBayar, 0, ',', '.'); ?></span>
                </div>
            </div>
            <?php else: ?>
            <div class="empty-state">
                <i class="fa-solid fa-calculator"></i>
                Masukkan nominal belanja di atas untuk melihat rincian diskon dan total pembayaran.
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Kolom Kanan: Tabel Riwayat Transaksi -->
    <div class="card">
        <div>
            <div class="header-title">
                <div class="icon-box" style="background: linear-gradient(135deg, #0ea5e9, #10b981);">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <h2>Riwayat Transaksi</h2>
                    <p>6 transaksi terakhir yang tercatat di MySQL</p>
                </div>
            </div>
            
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Belanja</th>
                            <th>Diskon</th>
                            <th>Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultRiwayat && $resultRiwayat->num_rows > 0): ?>
                            <?php while($row = $resultRiwayat->fetch_assoc()): ?>
                            <tr>
                                <td style="color: var(--text-muted); font-size: 11.5px;">
                                    <?= date('H:i • d/m', strtotime($row['tanggal'])); ?>
                                </td>
                                <td>Rp <?= number_format($row['total_belanja'], 0, ',', '.'); ?></td>
                                <td><span class="badge"><?= $row['persen_diskon']; ?>%</span></td>
                                <td style="font-weight: 700; color: var(--success);">
                                    Rp <?= number_format($row['total_bayar'], 0, ',', '.'); ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 36px 12px;">
                                    Belum ada riwayat transaksi tersimpan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer">
            <span><i class="fa-solid fa-database" style="color: var(--success);"></i> db_penjualan_diskon</span>
            <span>PHP & MySQL • Laragon</span>
        </div>
    </div>
</div>

<!-- Skrip JavaScript untuk Format Titik Otomatis Ribuan -->
<script>
    const inputBelanja = document.getElementById('total_belanja');

    inputBelanja.addEventListener('input', function () {
        let value = this.value.replace(/[^0-9]/g, '');
        if (value) {
            value = parseInt(value, 10).toLocaleString('id-ID');
        }
        this.value = value;
    });
</script>

</body>
</html>

<?php $conn->close(); ?>