<?php
session_start();
include 'koneksi.php';

// cek login
if($_SESSION['level']==""){
    header("location:index.php?pesan=gagal");
    exit;
}
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pegawai Desa</title>

    <style>
        body {
            margin: 0;
            font-family: "Inter", sans-serif;
            background: #F4F7F0;
            color: #2F3A2F;
        }

        /* Sidebar Pegawai */
        .sidebar {
            position: fixed;
            width: 230px;
            height: 100vh;
            background: #0d47a1;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            padding: 14px 25px;
            color: #E9F3E9;
            text-decoration: none;
            font-weight: 500;
            transition: 0.25s;
        }

        .sidebar a:hover {
            background: #7EA87E;
            padding-left: 30px;
        }

        /* Content */
        .content {
            margin-left: 230px;
            padding: 30px;
        }

        /* Header */
        .header {
            background: #ffffffff;
            padding: 18px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            color: #4C3F2C;
        }

                table {
    margin-left:30px;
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
    
        .logout {
            margin-top: 20px;
            display: inline-block;
            padding: 12px 20px;
            background: #C75F5F;
            color: #FFF;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.25s;
        }

        .logout:hover {
            background: #E17878;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>PEGAWAI</h2>

        <a href="#">Dashboard</a>
        <a href="suratmasuk.php">Data Surat Masuk</a>
        <a href="createsuratpegawai.php">Buat Surat</a>
        <a href="userdaripegawai.php">User</a>
        <a href="kegiatan.html">Kegiatan desa</a>

        <a class="logout" href="logout.php">Logout</a>
    </div>

    <!-- Content -->
    <div class="content">

        <div class="header">
            <h1>Selamat Datang, <?php echo $_SESSION['username']; ?> 👋</h1>
            <p>Anda login sebagai <b><?php echo $_SESSION['level']; ?></b></p>
        </div>

        <h2 class="daftar">Daftar Pengajuan Warga</h2>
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
    
</div>


    </div>

</body>
</html>
