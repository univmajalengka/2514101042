
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #F6E6EA, #E5EDE2);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 15px;
        }

        .container {
            width: 100%;
            max-width: 550px;
            background: #FFFFFF;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 35px rgba(83,107,85,0.12);
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            color: #536B55;
            font-size: 25px;
            margin-bottom: 8px;
        }

        .header p {
            color: #929292;
            font-size: 14px;
            margin-top: 5px;
        }

        .decoration {
            width: 60px;
            height: 4px;
            background: #D9A9B5;
            margin: 15px auto;
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #536B55;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #E5D9DD;
            border-radius: 10px;
            background: #FCFAFB;
            color: #444;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: #9BAF91;
            box-shadow: 0 0 0 3px rgba(155,175,145,0.15);
        }

        textarea {
            resize: vertical;
            min-height: 90px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .radio-group label {
            font-weight: normal;
            color: #555;
            display: flex;
            align-items: center;
            gap: 7px;
            margin: 0;
        }

        input[type="radio"] {
            accent-color: #829B7B;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 10px;
            background: #829B7B;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 5px;
        }

        .btn-submit:hover {
            background: #536B55;
            transform: translateY(-2px);
        }

        .alert {
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .success {
            background: #E5F1E3;
            color: #436443;
        }

        .error {
            background: #FBE8EC;
            color: #A34D60;
        }

        .footer {
            text-align: center;
            color: #999;
            font-size: 12px;
            margin-top: 22px;
        }

        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }

            .header h2 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Formulir Pendaftaran</h2>
        <div class="decoration"></div>
        <p>Pendaftaran Siswa Baru SMK Coding</p>
        <p>Silakan lengkapi data diri Anda.</p>
    </div>

    <?php if (isset($_GET['status']) &&
        $_GET['status'] === 'sukses'): ?>

        <div class="alert success">
            Pendaftaran berhasil! Data Anda telah disimpan.
        </div>

    <?php elseif (isset($_GET['status']) &&
        $_GET['status'] === 'gagal'): ?>

        <div class="alert error">
            Pendaftaran gagal. Silakan periksa data dan coba kembali.
        </div>

    <?php endif; ?>

    <form action="proses-pendaftaran-2.php" method="POST">

        <div class="form-group">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama"
                placeholder="Masukkan nama lengkap"
                maxlength="64" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat"
                placeholder="Masukkan alamat lengkap"
                maxlength="255" required></textarea>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>

            <div class="radio-group">
                <label>
                    <input type="radio" name="jenis_kelamin"
                        value="laki-laki" required>
                    Laki-laki
                </label>

                <label>
                    <input type="radio" name="jenis_kelamin"
                        value="perempuan">
                    Perempuan
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="agama">Agama</label>
            <select id="agama" name="agama" required>
                <option value="">-- Pilih Agama --</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Hindu">Hindu</option>
                <option value="Budha">Budha</option>
                <option value="Atheis">Atheis</option>
            </select>
        </div>

        <div class="form-group">
            <label for="sekolah_asal">Sekolah Asal</label>
            <input type="text" id="sekolah_asal"
                name="sekolah_asal"
                placeholder="Masukkan nama sekolah asal"
                maxlength="64" required>
        </div>

        <button type="submit" name="daftar" class="btn-submit">
            Daftar Sekarang
        </button>

    </form>

    <div class="footer">
        © 2026 SMK Coding | Formulir Pendaftaran Siswa Baru
    </div>

</div>

</body>
</html>
