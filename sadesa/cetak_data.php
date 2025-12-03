<!---cetak dokumen surat--->
<?php
// menghubungkan dengan koneksi database
include 'koneksi.php'; 
// mengambil data dari tabel surat_pengajuan
$data = mysqli_query($koneksi,"SELECT * FROM surat_pengajuan ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cetak Data Surat Pengajuan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body onload="window.print()">
    <h2>Data Surat Pengajuan Warga</h2>
    <table>
        <tr>
            <th>Nama</th>
            <th>NIK</th>
            <th>Jenis Surat</th>
            <th>Keterangan</th>
            <th>Tanggal Pengajuan</th>
            <th>Status</th>
        </tr>
        <?php
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?php echo $d['nama']; ?></td>
            <td><?php echo $d['nik']; ?></td>
            <td><?php echo $d['jenis_surat']; ?></td>
            <td><?php echo $d['keterangan']; ?></td>
            <td><?php echo $d['tanggal_pengajuan']; ?></td>
            <td><?php echo $d['status']; ?></td>
        </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>

