<?php 
session_start();

// cek apakah yang mengakses halaman ini sudah login
if($_SESSION['level']==""){
    header("location:index.php?pesan=gagal");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga Desa</title>

    <style>
        body {
            margin: 0;
            font-family: "Inter", sans-serif;
            background: #F4F7F0;
            color: #2F3A2F;
        }

        /* Sidebar */
        .sidebar {
            width: 230px;
            height: 100vh;
            background: #0d47a1; 
            position: fixed;
            padding-top: 30px;
            box-shadow: 3px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar h2 {
            text-align: center;
            color: white;
            margin-bottom: 35px;
            letter-spacing: 1px;
            font-size: 22px;
        }

        .sidebar a {
            display: block;
            padding: 14px 30px;
            color: #ECF5EB;
            text-decoration: none;
            font-weight: 500;
            transition: 0.25s;
        }

        .sidebar a:hover {
            background: #85B785;
            padding-left: 40px;
        }

        /* Content */
        .content {
            margin-left: 230px;
            padding: 30px;
        }

        .header {
            background: #FFFFFF;
            padding: 22px 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0;
            font-size: 26px;
        }

        .header p {
            margin-top: 6px;
            color: #4A5648;
        }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #D5E4D2;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: 0.25s;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 5px 18px rgba(0,0,0,0.12);
        }

        .card h3 {
            margin-bottom: 10px;
            color: #3A4A38;
        }

        /* Button Logout */
        .logout-btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 20px;
            background: #C65353;
            color: #FFF;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.25s;
        }

        .logout-btn:hover {
            background: #DA6A6A;
        }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>USER DESA</h2>

        <a href="#">Dashboard</a>
        <a href="pengajuan.php">Ajukan Surat</a>
        <a href="sejarah.html">Informasi Desa</a>
        <a href="kegiatan.html">Kegiatan Desa</a>

        <a class="logout-btn" href="logout.php">Keluar</a>
    </div>

    <!-- Content -->
    <div class="content">

        <div class="header">
            <h1>Halo, <?php echo $_SESSION['username']; ?>! 👋</h1>
            <p>Selamat datang di Dashboard Warga Desa</p>
        </div>

        <div class="cards">

            <div class="card">
                <h3>Ajukan Surat</h3>
                <p>Buat permohonan surat seperti Domisili, SKTM, Usaha, dll.</p>
            </div>

            <div class="card">
                <h3>Status Pengajuan</h3>
                <p>Lihat perkembangan surat yang sedang diproses.</p>
            </div>

            <div class="card">
                <h3>Kegiatan Desa</h3>
                <p>Informasi kegiatan desa terbaru dan jadwal acara.</p>
            </div>

            <div class="card">
                <h3>Informasi Warga</h3>
                <p>Pemberitahuan penting yang disampaikan oleh pengurus desa.</p>
            </div>

        </div>

    </div>

</body>
</html>
