
<?php 
session_start();
include 'koneksi.php';

// cek apakah yang mengakses halaman ini sudah login
if(!isset($_SESSION['level']) || $_SESSION['level']==""){
    header("location:index.php?pesan=gagal");
    exit;
}

$q_pegawai = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM user WHERE level='pegawai'");
$d_pegawai = mysqli_fetch_assoc($q_pegawai);
$total_pegawai = $d_pegawai['total'];

$q_diproses = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM surat_pengajuan WHERE status='Menunggu'");
$d_diproses = mysqli_fetch_assoc($q_diproses);
$total_diproses = $d_diproses['total'];

$q_user = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM user WHERE level='user'");
$d_user = mysqli_fetch_assoc($q_user);
$total_user = $d_user['total'];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Desa</title>

    <style>
        body {
            margin: 0;
            font-family: "Inter", sans-serif;
            background: #F4F7F0;
            color: #2F3A2F;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #0d47a1;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            color: #FFF;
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
            background: #6D956D;
            padding-left: 30px;
        }

        /* Content Area */
        .content {
            margin-left: 250px;
            padding: 30px;
        }

        /* Header */
        .header {
            background: #EFEFE7;
            padding: 18px 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            color: #4C3F2C;
        }

        /* Card */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: #FFF;
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #D8E3D2;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: 0.25s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 18px rgba(0,0,0,0.1);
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

        .daftar{
            margin-left:350px;
        }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>SADESA</h2>

        <a href="#">Dashboard</a>
        <a href="totaluser.php">User</a>
        <a href="totalpegawai.php">Pegawai</a>
        <a href="readersurat.php">Data Pengajuan surat</a>
        <a href="struktur.php">Struktur organisasi</a>
        <a href="suratmasuk.php">Data surat masuk</a>

        <a class="logout" href="logout.php">Logout</a>
    </div>

    <!-- Content -->
    <div class="content">

        <div class="header">
            <h1>Selamat Datang, <?php echo $_SESSION['username']; ?> 👋</h1>
            <p>Anda login sebagai <b><?php echo $_SESSION['level']; ?></b></p>
        </div>

        <!-- Cards Section -->
        <div class="cards">
            <div class="card">
                <h3>Total Penduduk</h3>
                <p> 8.705 jiwa</p>
            </div>

            <div class="card">
            <h3>Surat Diproses</h3>
            <p><?php echo $total_diproses; ?> Surat</p>
            </div>


            <div class="card">
                <h3>Pegawai total</h3>
                <p><?php echo $total_pegawai; ?> Pegawai</p>

            </div>

            <div class="card">
                <h3>Total user</h3>
                <p><?php echo $total_user; ?> pengguna</p>

            </div>
        </div>
    </div>

</body>
</html>
