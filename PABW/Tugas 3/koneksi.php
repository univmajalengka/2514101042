
<?php

$server = "localhost";
$user = "root";
$password = "";
$nama_database = "pendaftaran_siswa";

// Mengatur pelaporan error MySQL
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {

    $db = mysqli_connect(
        $server,
        $user,
        $password,
        $nama_database
    );

    // Mengatur karakter database
    mysqli_set_charset($db, "utf8mb4");

} catch (mysqli_sql_exception $e) {

    error_log($e->getMessage());

    die("Koneksi database gagal. Periksa konfigurasi database Anda.");

}

?>
