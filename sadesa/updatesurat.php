<?php
include 'koneksi.php';

// Jika tidak ada ID, kembali
if (!isset($_GET['id'])) {
    header("Location: suratmasuk.php");
    exit;
}

$id = $_GET['id'];

// Ambil data dari database berdasarkan ID
$data = mysqli_query($koneksi, "SELECT * FROM surat_pengajuan WHERE id='$id'");
$d = mysqli_fetch_assoc($data);

// Jika data tidak ditemukan
if (!$d) {
    echo "Data tidak ditemukan!";
    exit;
}

// UPDATE jika tombol submit ditekan
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $jenis_surat = $_POST['jenis_surat'];
    $keterangan = $_POST['keterangan'];
    $tanggal = $_POST['tanggal_pengajuan'];
    $status = $_POST['status'];

    mysqli_query($koneksi, "UPDATE surat_pengajuan SET 
        nama='$nama',
        nik='$nik',
        jenis_surat='$jenis_surat',
        keterangan='$keterangan',
        tanggal_pengajuan='$tanggal',
        status='$status'
        WHERE id='$id'
    ");

    header("Location: suratmasuk.php?update=berhasil");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Surat Pengajuan</title>
    <style>
        body { font-family: Arial; background: #eef5ff; padding: 30px; }
        .container { background: white; padding: 20px; width: 450px; margin:auto; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        input, select, textarea {
            width: 100%; padding: 10px; margin: 10px 0; border-radius: 6px; border: 1px solid #aaa;
        }
        button {
            padding: 10px 20px; background: #3498db; color:white; border:none;
            border-radius: 6px;cursor:pointer;font-size:15px;
        }
        button:hover { background:#217dbb; }
        a { text-decoration:none; color:#555; }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Pengajuan Surat</h2>

    <form method="POST">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= $d['nama']; ?>" required>

        <label>NIK</label>
        <input type="text" name="nik" value="<?= $d['nik']; ?>" required>

        <label>Jenis Surat</label>
        <select name="jenis_surat" required>
            <option value="<?= $d['jenis_surat']; ?>" selected><?= $d['jenis_surat']; ?></option>
            <option value="Surat Keterangan Usaha">Surat Keterangan Usaha</option>
            <option value="Surat Keterangan Domisili">Surat Keterangan Domisili</option>
            <option value="Surat Pengantar SKCK">Surat Pengantar SKCK</option>
        </select>

        <label>Keterangan</label>
        <textarea name="keterangan" required><?= $d['keterangan']; ?></textarea>

        <label>Tanggal Pengajuan</label>
        <input type="date" name="tanggal_pengajuan" value="<?= $d['tanggal_pengajuan']; ?>" required>

        <label>Status</label>
        <select name="status" required>
            <option value="<?= $d['status']; ?>" selected><?= $d['status']; ?></option>
            <option value="Menunggu">Menunggu</option>
            <option value="Diproses">Diproses</option>
            <option value="Selesai">Selesai</option>
        </select>

        <button type="submit" name="update">Simpan Perubahan</button>
    </form>

    <br>
    <a href="suratmasuk.php">← Kembali</a>
</div>

</body>
</html>
