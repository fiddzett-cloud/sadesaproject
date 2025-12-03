<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

a.tambah-btn {
    background: #3498db;
    color: white;
    padding: 10px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 14px;
}

a.tambah-btn:hover {
    background: #217dbb;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #3498db;
    color: white;
    padding: 12px;
    text-align: left;
    font-size: 14px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

tr:hover {
    background: #f2f8ff;
}

.action-btn {
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 12px;
    color: white;
}

.edit {
    background: #f39c12;
}

.edit:hover {
    background: #d4880f;
}

.hapus {
    background: #e74c3c;
}

.hapus:hover {
    background: #c0392b;
}
</style>

<h2>Daftar Surat Pengajuan Warga</h2>

<a href="createsurat.php" class="tambah-btn">+ Buat Pengajuan Surat</a>

    <!--Tombol Cetak data (print) -->
    <a href="cetak_data.php" class="tambah-btn" style="background:#2ecc71; margin-left:10px;">🖨️ Cetak Data Surat</a>
    

    

<table>
    
    <tr>
        <!-- <th>ID</th>  ID DIHILANGKAN -->
        <th>Nama</th>
        <th>NIK</th>
        <th>Jenis Surat</th>
        <th>Keterangan</th>
        <th>Tanggal Pengajuan</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

<?php
$data = mysqli_query($koneksi, "SELECT * FROM surat_pengajuan ORDER BY id DESC");
while ($d = mysqli_fetch_array($data)) {
?>
    <tr>
        <!-- <td><?= $d['id']; ?></td>  ID DIHILANGKAN -->
        <td><?= $d['nama']; ?></td>
        <td><?= $d['nik']; ?></td>
        <td><?= $d['jenis_surat']; ?></td>
        <td><?= $d['keterangan']; ?></td>
        <td><?= $d['tanggal_pengajuan']; ?></td>
        <td><?= $d['status']; ?></td>
        <td>
            <a class="action-btn edit" href="updatesurat.php?id=<?= $d['id']; ?>">Edit</a>
            <a class="action-btn hapus" href="deletesurat.php?id=<?= $d['id']; ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
    </tr>
<?php } ?>

</table>

</body>
</html>
