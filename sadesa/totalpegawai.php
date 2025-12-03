<?php
session_start();
// cek apakah yang mengakses halaman ini sudah login
if(!isset($_SESSION['level']) || $_SESSION['level'] != "admin"){
    header("location:index.php?pesan=gagal");
    exit;
}
include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User | Admin</title>

    <style>
        body {
            margin: 0;
            padding: 40px;
            font-family: "Inter", sans-serif;
            background: #eaf2ff;
            color: #2c3e50;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.1);
        }

        .header-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h2 {
            margin: 0;
            font-size: 24px;
            color: #1e3c72;
        }

        /* Tombol Tambah User */
        .btn-tambah {
            padding: 10px 18px;
            background: #1e88e5;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            transition: 0.25s;
        }
        .btn-tambah:hover { background: #0d6efd; }

        /* Tabel */
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        th {
            background: #1e88e5;
            color: white;
            padding: 12px;
            font-size: 14px;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        tr:hover { background: #f2f8ff; }

        /* Badges Level */
        .badge {
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 12px;
            color: white;
            font-weight: 600;
        }
        .admin { background: #e74c3c; }
        .user { background: #3498db; }
        .pegawai { background: #27ae60; }

        /* Tombol Edit / Hapus */
        .btn-edit, .btn-hapus {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 12px;
            text-decoration: none;
            color: white;
            margin-right: 5px;
        }
        .btn-edit { background: #f39c12; }
        .btn-edit:hover { background: #e67e22; }

        .btn-hapus { background: #e74c3c; }
        .btn-hapus:hover { background: #c0392b; }
    </style>
</head>

<body>

<div class="container">

    <div class="header-box">
        <h2>👥 Daftar Pegawai</h2>
        <a href="tambahpegawai.php" class="btn-tambah">+ Tambah Pegawai</a>
    </div>

    <table>
        <tr>
            <th>ID User</th>
            <th>Username</th>
            <th>Level</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query = mysqli_query($koneksi, "SELECT * FROM user WHERE level='pegawai' ORDER BY id_user DESC");
        while($data = mysqli_fetch_assoc($query)){
            $level = $data['level'];
        ?>

        <tr>
            <td><?= $data['id_user']; ?></td>
            <td><?= $data['username']; ?></td>
            <td>
                <span class="badge 
                    <?= $level == 'admin' ? 'admin' : ($level == 'pegawai' ? 'pegawai' : 'user'); ?>">
                    <?= ucfirst($level); ?>
                </span>
            </td>

            <td>
                <a href="editpegawai.php?id=<?= $data['id_user']; ?>" class="btn-edit">Edit</a>
                <a href="hapuspegawai.php?id=<?= $data['id_user']; ?>" 
                   class="btn-hapus" 
                   onclick="return confirm('Yakin ingin menghapus pegawai ini?');">
                   Hapus
                </a>
            </td>
        </tr>

        <?php } ?>
    </table>

</div>

</body>
</html>
