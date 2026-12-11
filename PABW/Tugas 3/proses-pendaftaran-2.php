
<?php

require_once "koneksi.php";

// Memastikan formulir dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST" ||
    !isset($_POST['daftar'])) {
    die("Akses dilarang!");
}

// Mengambil data formulir
$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jk = $_POST['jenis_kelamin'] ?? '';
$agama = $_POST['agama'] ?? '';
$sekolah = trim($_POST['sekolah_asal'] ?? '');

// Validasi data kosong
if (
    $nama === '' ||
    $alamat === '' ||
    $jk === '' ||
    $agama === '' ||
    $sekolah === ''
) {
    header("Location: Form-daftar.php?status=gagal");
    exit;
}

// Validasi jenis kelamin
if (!in_array($jk, ['laki-laki', 'perempuan'], true)) {
    header("Location: Form-daftar.php?status=gagal");
    exit;
}

// Validasi agama
if (!in_array(
    $agama,
    ['Islam', 'Kristen', 'Hindu', 'Budha', 'Atheis'],
    true
)) {
    header("Location: Form-daftar.php?status=gagal");
    exit;
}

// Validasi panjang data
if (
    mb_strlen($nama) > 64 ||
    mb_strlen($alamat) > 255 ||
    mb_strlen($jk) > 16 ||
    mb_strlen($agama) > 16 ||
    mb_strlen($sekolah) > 64
) {
    header("Location: Form-daftar.php?status=gagal");
    exit;
}

try {

    // Query menggunakan Prepared Statement
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    // Menjalankan query
    mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);

    // Redirect jika berhasil
    header("Location: Form-daftar.php?status=sukses");
    exit;

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    header("Location: Form-daftar.php?status=gagal");
    exit;
}

?>
