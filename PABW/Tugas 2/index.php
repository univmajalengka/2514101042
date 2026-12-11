<<<<<<< HEAD
<?php
// Konfigurasi koneksi database MySQL (Laragon / Localhost)
$host     = "localhost";
$username = "root";
$password = ""; 
$database = "db_diskon";

// 1. Hubungkan ke MySQL TANPA langsung menyebutkan nama database
$conn = mysqli_connect($host, $username, $password);

if (!$conn) {
    die("Koneksi ke MySQL gagal: " . mysqli_connect_error());
}

// 2. Buat database 'db_diskon' jika belum ada
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS db_diskon");

// 3. Pilih database tersebut
mysqli_select_db($conn, $database);

// 4. Buat tabel 'transaksi' jika belum ada
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total_belanja DECIMAL(15, 2) NOT NULL,
    persentase_diskon INT NOT NULL,
    nominal_diskon DECIMAL(15, 2) NOT NULL,
    total_bayar DECIMAL(15, 2) NOT NULL,
    waktu_transaksi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

/**
 * Prosedur/Fungsi hitungDiskon()
 * Menerima parameter total belanja dan mengembalikan nilai nominal diskon
 */
function hitungDiskon($totalBelanja) {
    if ($totalBelanja >= 100000) {
        $diskon = 0.10 * $totalBelanja; // Diskon 10%
    } elseif ($totalBelanja >= 50000 && $totalBelanja < 100000) {
        $diskon = 0.05 * $totalBelanja; // Diskon 5%
    } else {
        $diskon = 0; // Tidak ada diskon
    }
    return $diskon;
}

// Helper format mata uang Rupiah
function formatRupiah($angka) {
    return "Rp. " . number_format($angka, 0, ',', '.');
}

// Inisialisasi default menggunakan contoh soal (Rp. 120.000)
$totalBelanja = 120000;
$statusSimpan = "";

// Jika form disubmit oleh pengguna
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hitung'])) {
    $totalBelanja = (float) $_POST['total_belanja'];
    
    // Panggil prosedur hitungDiskon()
    $nominalDiskon = hitungDiskon($totalBelanja);
    $totalBayar    = $totalBelanja - $nominalDiskon;
    
    // Tentukan persentase untuk database
    $persenDiskon = 0;
    if ($totalBelanja >= 100000) {
        $persenDiskon = 10;
    } elseif ($totalBelanja >= 50000) {
        $persenDiskon = 5;
    }

    // Simpan data ke database MySQL
    $stmt = $conn->prepare("INSERT INTO transaksi (total_belanja, persentase_diskon, nominal_diskon, total_bayar) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("didd", $totalBelanja, $persenDiskon, $nominalDiskon, $totalBayar);
        if ($stmt->execute()) {
            $statusSimpan = "Transaksi berhasil dikalkulasi dan diamankan ke database!";
        }
        $stmt->close();
    }
} else {
    // Jalankan prosedur untuk contoh default awal Rp. 120.000
    $nominalDiskon = hitungDiskon($totalBelanja);
    $totalBayar    = $totalBelanja - $nominalDiskon;
    $persenDiskon  = 10;
}

// Ambil riwayat transaksi dari database (maksimal 10 data terakhir)
$queryRiwayat = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Discount Calculator - PABW</title>
    <!-- Tailwind CSS & Google Fonts Inter -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 min-h-screen py-10 px-4 text-slate-100 flex flex-col justify-between">

    <div class="max-w-4xl mx-auto w-full space-y-8">
        
        <!-- Header Banner Modern -->
        <div class="relative overflow-hidden bg-gradient-to-r from-violet-600 via-indigo-600 to-cyan-500 rounded-3xl p-8 shadow-2xl shadow-indigo-500/20 border border-white/10">
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative z-10">
                <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-semibold tracking-wide uppercase mb-3 text-white">
                    Modul Prosedur PHP & MySQL
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Kalkulator Diskon Pintar</h1>
                <p class="text-indigo-100 text-sm md:text-base mt-2 max-w-xl">
                    Sistem otomatis berbasis prosedur <code class="bg-black/30 px-2 py-0.5 rounded text-cyan-300 font-mono">hitungDiskon()</code> dengan antarmuka dinamis dan penyimpanan riwayat transaksi terstruktur.
                </p>
            </div>
        </div>

        <?php if ($statusSimpan): ?>
            <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-4 rounded-2xl shadow-lg backdrop-blur-sm animate-pulse text-sm">
                <svg class="w-5 h-5 flex-shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span><?= $statusSimpan ?></span>
            </div>
        <?php endif; ?>

        <!-- Grid Form & Result Card -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Card Form Input -->
            <div class="bg-slate-900/60 backdrop-blur-xl p-7 rounded-3xl shadow-xl border border-slate-800 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Input Transaksi
                    </h2>
                    
                    <form method="POST" action="" class="space-y-5">
                        <div>
                            <label for="total_belanja" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Total Belanja Konsumen (Rp)
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 font-bold">Rp</span>
                                <input type="number" name="total_belanja" id="total_belanja" required min="0" step="100"
                                       value="<?= htmlspecialchars($totalBelanja) ?>"
                                       class="w-full pl-12 pr-4 py-3.5 bg-slate-950/60 rounded-2xl border border-slate-700/60 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition font-semibold text-lg text-white"
                                       placeholder="120000">
                            </div>
                        </div>
                        
                        <!-- Syarat Diskon Badge Box -->
                        <div class="bg-slate-950/40 p-4 rounded-2xl border border-slate-800 text-xs text-slate-300 space-y-2">
                            <p class="font-bold text-indigo-300 uppercase tracking-wide">Aturan Diskon Aktif:</p>
                            <div class="grid grid-cols-1 gap-1.5">
                                <div class="flex justify-between items-center py-1 border-b border-slate-800/60">
                                    <span>&ge; Rp. 100.000</span>
                                    <span class="font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-md">Diskon 10%</span>
                                </div>
                                <div class="flex justify-between items-center py-1 border-b border-slate-800/60">
                                    <span>Rp. 50.000 - Rp. 99.999</span>
                                    <span class="font-bold text-amber-400 bg-amber-500/10 px-2 py-0.5 rounded-md">Diskon 5%</span>
                                </div>
                                <div class="flex justify-between items-center py-1">
                                    <span>&lt; Rp. 50.000</span>
                                    <span class="font-bold text-slate-400 bg-slate-800 px-2 py-0.5 rounded-md">Tanpa Diskon</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="hitung"
                                class="w-full bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white font-bold py-3.5 px-4 rounded-2xl shadow-lg shadow-indigo-600/30 transition duration-200 cursor-pointer active:scale-[0.98]">
                            Hitung & Simpan ke Database
                        </button>
                    </form>
                </div>
            </div>

            <!-- Card Rincian Hasil Kalkulasi -->
            <div class="bg-slate-900/60 backdrop-blur-xl p-7 rounded-3xl shadow-xl border border-slate-800 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-5">
                        <h2 class="text-lg font-bold text-white flex items-center gap-2">
                            <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            Rincian Perhitungan
                        </h2>
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                            <?= isset($_POST['hitung']) ? 'Hasil Input' : 'Contoh (Rp. 120.000)' ?>
                        </span>
                    </div>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between items-center py-2 border-b border-slate-800/60">
                            <span class="text-slate-400">Total Belanja</span>
                            <span class="font-bold text-white text-base"><?= formatRupiah($totalBelanja) ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-slate-800/60">
                            <span class="text-slate-400">Diskon Diperoleh (<?= $persenDiskon ?>%)</span>
                            <span class="font-bold text-rose-400 text-base">- <?= formatRupiah($nominalDiskon) ?></span>
                        </div>
                        <div class="bg-indigo-950/40 p-4 rounded-2xl border border-indigo-500/20 flex justify-between items-center mt-4">
                            <span class="font-bold text-indigo-200">Total Bayar Akhir</span>
                            <span class="text-xl md:text-2xl font-extrabold text-emerald-400">
                                <?= formatRupiah($totalBayar) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-800/60 text-center">
                    <code class="text-xs text-slate-500 font-mono bg-slate-950 px-3 py-1 rounded-lg">
                        Prosedur: hitungDiskon(<?= $totalBelanja ?>)
                    </code>
                </div>
            </div>

        </div>

        <!-- Tabel Riwayat Database Modern -->
        <div class="bg-slate-900/60 backdrop-blur-xl p-7 rounded-3xl shadow-xl border border-slate-800">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Riwayat Transaksi Database MySQL
                </h2>
                <span class="text-xs text-slate-400 bg-slate-800/80 px-3 py-1 rounded-full">10 Data Terakhir</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/60 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-800">
                            <th class="py-3.5 px-4 rounded-l-xl">No</th>
                            <th class="py-3.5 px-4">Total Belanja</th>
                            <th class="py-3.5 px-4">Diskon</th>
                            <th class="py-3.5 px-4">Total Bayar</th>
                            <th class="py-3.5 px-4 rounded-r-xl">Waktu Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/40 text-sm">
                        <?php if (mysqli_num_rows($queryRiwayat) > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($queryRiwayat)): ?>
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="py-3.5 px-4 text-slate-500 font-semibold"><?= $no++ ?></td>
                                    <td class="py-3.5 px-4 font-medium text-slate-200"><?= formatRupiah($row['total_belanja']) ?></td>
                                    <td class="py-3.5 px-4 text-rose-400 font-medium">
                                        <?= formatRupiah($row['nominal_diskon']) ?> <span class="text-xs bg-rose-500/10 px-1.5 py-0.5 rounded text-rose-300 font-semibold">(<?= $row['persentase_diskon'] ?>%)</span>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-emerald-400"><?= formatRupiah($row['total_bayar']) ?></td>
                                    <td class="py-3.5 px-4 text-slate-400 text-xs font-mono"><?= $row['waktu_transaksi'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500 italic">
                                    Belum ada catatan riwayat transaksi tersimpan di database.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <footer class="mt-12 text-center text-xs text-slate-500">
        &copy; 2026 Tugas Pemrograman Aplikasi Berbasis Web (PABW) &bull; Universitas Majalengka
    </footer>

</body>
=======
<?php
// Konfigurasi koneksi database MySQL (Laragon / Localhost)
$host     = "localhost";
$username = "root";
$password = ""; 
$database = "db_diskon";

// 1. Hubungkan ke MySQL TANPA langsung menyebutkan nama database
$conn = mysqli_connect($host, $username, $password);

if (!$conn) {
    die("Koneksi ke MySQL gagal: " . mysqli_connect_error());
}

// 2. Buat database 'db_diskon' jika belum ada
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS db_diskon");

// 3. Pilih database tersebut
mysqli_select_db($conn, $database);

// 4. Buat tabel 'transaksi' jika belum ada
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    total_belanja DECIMAL(15, 2) NOT NULL,
    persentase_diskon INT NOT NULL,
    nominal_diskon DECIMAL(15, 2) NOT NULL,
    total_bayar DECIMAL(15, 2) NOT NULL,
    waktu_transaksi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

/**
 * Prosedur/Fungsi hitungDiskon()
 * Menerima parameter total belanja dan mengembalikan nilai nominal diskon
 */
function hitungDiskon($totalBelanja) {
    if ($totalBelanja >= 100000) {
        $diskon = 0.10 * $totalBelanja; // Diskon 10%
    } elseif ($totalBelanja >= 50000 && $totalBelanja < 100000) {
        $diskon = 0.05 * $totalBelanja; // Diskon 5%
    } else {
        $diskon = 0; // Tidak ada diskon
    }
    return $diskon;
}

// Helper format mata uang Rupiah
function formatRupiah($angka) {
    return "Rp. " . number_format($angka, 0, ',', '.');
}

// Inisialisasi default menggunakan contoh soal (Rp. 120.000)
$totalBelanja = 120000;
$statusSimpan = "";

// Jika form disubmit oleh pengguna
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hitung'])) {
    $totalBelanja = (float) $_POST['total_belanja'];
    
    // Panggil prosedur hitungDiskon()
    $nominalDiskon = hitungDiskon($totalBelanja);
    $totalBayar    = $totalBelanja - $nominalDiskon;
    
    // Tentukan persentase untuk database
    $persenDiskon = 0;
    if ($totalBelanja >= 100000) {
        $persenDiskon = 10;
    } elseif ($totalBelanja >= 50000) {
        $persenDiskon = 5;
    }

    // Simpan data ke database MySQL
    $stmt = $conn->prepare("INSERT INTO transaksi (total_belanja, persentase_diskon, nominal_diskon, total_bayar) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("didd", $totalBelanja, $persenDiskon, $nominalDiskon, $totalBayar);
        if ($stmt->execute()) {
            $statusSimpan = "Transaksi berhasil dikalkulasi dan diamankan ke database!";
        }
        $stmt->close();
    }
} else {
    // Jalankan prosedur untuk contoh default awal Rp. 120.000
    $nominalDiskon = hitungDiskon($totalBelanja);
    $totalBayar    = $totalBelanja - $nominalDiskon;
    $persenDiskon  = 10;
}

// Ambil riwayat transaksi dari database (maksimal 10 data terakhir)
$queryRiwayat = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY id DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Discount Calculator - PABW</title>
    <!-- Tailwind CSS & Google Fonts Inter -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 min-h-screen py-10 px-4 text-slate-100 flex flex-col justify-between">

    <div class="max-w-4xl mx-auto w-full space-y-8">
        
        <!-- Header Banner Modern -->
        <div class="relative overflow-hidden bg-gradient-to-r from-violet-600 via-indigo-600 to-cyan-500 rounded-3xl p-8 shadow-2xl shadow-indigo-500/20 border border-white/10">
            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative z-10">
                <span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-full text-xs font-semibold tracking-wide uppercase mb-3 text-white">
                    Modul Prosedur PHP & MySQL
                </span>
                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">Kalkulator Diskon Pintar</h1>
                <p class="text-indigo-100 text-sm md:text-base mt-2 max-w-xl">
                    Sistem otomatis berbasis prosedur <code class="bg-black/30 px-2 py-0.5 rounded text-cyan-300 font-mono">hitungDiskon()</code> dengan antarmuka dinamis dan penyimpanan riwayat transaksi terstruktur.
                </p>
            </div>
        </div>

        <?php if ($statusSimpan): ?>
            <div class="flex items-center gap-3 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-4 rounded-2xl shadow-lg backdrop-blur-sm animate-pulse text-sm">
                <svg class="w-5 h-5 flex-shrink-0 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span><?= $statusSimpan ?></span>
            </div>
        <?php endif; ?>

        <!-- Grid Form & Result Card -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Card Form Input -->
            <div class="bg-slate-900/60 backdrop-blur-xl p-7 rounded-3xl shadow-xl border border-slate-800 flex flex-col justify-between">
                <div>
                    <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Input Transaksi
                    </h2>
                    
                    <form method="POST" action="" class="space-y-5">
                        <div>
                            <label for="total_belanja" class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2">
                                Total Belanja Konsumen (Rp)
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 font-bold">Rp</span>
                                <input type="number" name="total_belanja" id="total_belanja" required min="0" step="100"
                                       value="<?= htmlspecialchars($totalBelanja) ?>"
                                       class="w-full pl-12 pr-4 py-3.5 bg-slate-950/60 rounded-2xl border border-slate-700/60 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition font-semibold text-lg text-white"
                                       placeholder="120000">
                            </div>
                        </div>
                        
                        <!-- Syarat Diskon Badge Box -->
                        <div class="bg-slate-950/40 p-4 rounded-2xl border border-slate-800 text-xs text-slate-300 space-y-2">
                            <p class="font-bold text-indigo-300 uppercase tracking-wide">Aturan Diskon Aktif:</p>
                            <div class="grid grid-cols-1 gap-1.5">
                                <div class="flex justify-between items-center py-1 border-b border-slate-800/60">
                                    <span>&ge; Rp. 100.000</span>
                                    <span class="font-bold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-md">Diskon 10%</span>
                                </div>
                                <div class="flex justify-between items-center py-1 border-b border-slate-800/60">
                                    <span>Rp. 50.000 - Rp. 99.999</span>
                                    <span class="font-bold text-amber-400 bg-amber-500/10 px-2 py-0.5 rounded-md">Diskon 5%</span>
                                </div>
                                <div class="flex justify-between items-center py-1">
                                    <span>&lt; Rp. 50.000</span>
                                    <span class="font-bold text-slate-400 bg-slate-800 px-2 py-0.5 rounded-md">Tanpa Diskon</span>
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="hitung"
                                class="w-full bg-gradient-to-r from-indigo-500 to-violet-600 hover:from-indigo-600 hover:to-violet-700 text-white font-bold py-3.5 px-4 rounded-2xl shadow-lg shadow-indigo-600/30 transition duration-200 cursor-pointer active:scale-[0.98]">
                            Hitung & Simpan ke Database
                        </button>
                    </form>
                </div>
            </div>

            <!-- Card Rincian Hasil Kalkulasi -->
            <div class="bg-slate-900/60 backdrop-blur-xl p-7 rounded-3xl shadow-xl border border-slate-800 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between border-b border-slate-800 pb-3 mb-5">
                        <h2 class="text-lg font-bold text-white flex items-center gap-2">
                            <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                            Rincian Perhitungan
                        </h2>
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                            <?= isset($_POST['hitung']) ? 'Hasil Input' : 'Contoh (Rp. 120.000)' ?>
                        </span>
                    </div>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between items-center py-2 border-b border-slate-800/60">
                            <span class="text-slate-400">Total Belanja</span>
                            <span class="font-bold text-white text-base"><?= formatRupiah($totalBelanja) ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-slate-800/60">
                            <span class="text-slate-400">Diskon Diperoleh (<?= $persenDiskon ?>%)</span>
                            <span class="font-bold text-rose-400 text-base">- <?= formatRupiah($nominalDiskon) ?></span>
                        </div>
                        <div class="bg-indigo-950/40 p-4 rounded-2xl border border-indigo-500/20 flex justify-between items-center mt-4">
                            <span class="font-bold text-indigo-200">Total Bayar Akhir</span>
                            <span class="text-xl md:text-2xl font-extrabold text-emerald-400">
                                <?= formatRupiah($totalBayar) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-800/60 text-center">
                    <code class="text-xs text-slate-500 font-mono bg-slate-950 px-3 py-1 rounded-lg">
                        Prosedur: hitungDiskon(<?= $totalBelanja ?>)
                    </code>
                </div>
            </div>

        </div>

        <!-- Tabel Riwayat Database Modern -->
        <div class="bg-slate-900/60 backdrop-blur-xl p-7 rounded-3xl shadow-xl border border-slate-800">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-lg font-bold text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    Riwayat Transaksi Database MySQL
                </h2>
                <span class="text-xs text-slate-400 bg-slate-800/80 px-3 py-1 rounded-full">10 Data Terakhir</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-950/60 text-slate-400 text-xs uppercase tracking-wider border-b border-slate-800">
                            <th class="py-3.5 px-4 rounded-l-xl">No</th>
                            <th class="py-3.5 px-4">Total Belanja</th>
                            <th class="py-3.5 px-4">Diskon</th>
                            <th class="py-3.5 px-4">Total Bayar</th>
                            <th class="py-3.5 px-4 rounded-r-xl">Waktu Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/40 text-sm">
                        <?php if (mysqli_num_rows($queryRiwayat) > 0): ?>
                            <?php $no = 1; while ($row = mysqli_fetch_assoc($queryRiwayat)): ?>
                                <tr class="hover:bg-slate-800/30 transition">
                                    <td class="py-3.5 px-4 text-slate-500 font-semibold"><?= $no++ ?></td>
                                    <td class="py-3.5 px-4 font-medium text-slate-200"><?= formatRupiah($row['total_belanja']) ?></td>
                                    <td class="py-3.5 px-4 text-rose-400 font-medium">
                                        <?= formatRupiah($row['nominal_diskon']) ?> <span class="text-xs bg-rose-500/10 px-1.5 py-0.5 rounded text-rose-300 font-semibold">(<?= $row['persentase_diskon'] ?>%)</span>
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-emerald-400"><?= formatRupiah($row['total_bayar']) ?></td>
                                    <td class="py-3.5 px-4 text-slate-400 text-xs font-mono"><?= $row['waktu_transaksi'] ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500 italic">
                                    Belum ada catatan riwayat transaksi tersimpan di database.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <footer class="mt-12 text-center text-xs text-slate-500">
        &copy; 2026 Tugas Pemrograman Aplikasi Berbasis Web (PABW) &bull; Universitas Majalengka
    </footer>

</body>
>>>>>>> origin/main
</html>