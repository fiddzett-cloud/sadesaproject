
<?php 
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $jenis = $_POST['jenis_surat'];
    $ket = $_POST['keterangan'];
    $tgl = date('Y-m-d');

    mysqli_query($koneksi, "INSERT INTO surat_pengajuan 
                            (nama, nik, jenis_surat, keterangan, tanggal_pengajuan)
                            VALUES('$nama','$nik','$jenis','$ket','$tgl')");

    // Redirect ke halaman daftar setelah submit
    header("Location: dashboardpegawai.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Surat</title>
</head>
<body>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f8ff;
    padding: 30px;
}

h2 {
    margin-bottom: 20px;
    color: #2c3e50;
}

.form-box {
    background: white;
    width:1200px;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
}

label {
    font-weight: bold;
    color: #34495e;
}

input, select, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    margin-bottom: 15px;
    border: 1px solid #ccd6dd;
    border-radius: 6px;
    font-size: 14px;
}

textarea {
    height: 80px;
}

button {
    background: #3498db;
    color: white;
    border: none;
    padding: 12px 18px;
    font-size: 14px;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #2384c6;
}
</style>

<h2>Form Pengajuan Surat</h2>

<div class="form-box">

<form action="" method="post">

    <label>Nama:</label>
    <input type="text" name="nama" required>

    <label>NIK:</label>
    <input type="text" name="nik" required>

    <label>Jenis Surat:</label>
    <select name="jenis_surat" required>
        <option value="">-- Pilih --</option>
        <option>Surat Keterangan Domisili</option>
        <option>Surat Keterangan Usaha</option>
        <option>Surat Pengantar SKCK</option>
        <option>Surat Kehilangan</option>
        <option>Lainnya</option>
    </select>

    <label>Keterangan:</label>
    <textarea name="keterangan" required></textarea>

    <button type="submit" name="simpan">Kirim Pengajuan</button>
    <a href="dashboardpegawai.php" class="btn-back">← Kembali</a>

</form>

</div>

</body>
</html>
