<?php
session_start();
if(!isset($_SESSION['level']) || $_SESSION['level'] != "admin"){
    header("location:index.php?pesan=gagal");
    exit;
}
include 'koneksi.php';

// Ambil ID user
$id = $_GET['id'];

// Ambil data user
$query = mysqli_query($koneksi, "SELECT * FROM user WHERE id_user='$id'");
$data = mysqli_fetch_assoc($query);

// Jika user tidak ditemukan
if (!$data) {
    echo "User tidak ditemukan!";
    exit;
}

// Jika tombol update ditekan
if (isset($_POST['update'])) {

    $username = $_POST['username'];
    $level = $_POST['level'];
    $passwordBaru = $_POST['password'];

    // Jika password baru kosong → jangan update password
    if ($passwordBaru == "") {
        $update = "UPDATE user SET username='$username', level='$level' WHERE id_user='$id'";
    } else {
        $passwordFinal = password_hash($passwordBaru, PASSWORD_DEFAULT);
        $update = "UPDATE user SET username='$username', password='$passwordFinal', level='$level' WHERE id_user='$id'";
    }

    mysqli_query($koneksi, $update);

    echo "<script>
        alert('Data pegawai berhasil diperbarui!');
        window.location='totalpegawai.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>

<style>
    body {
        margin: 0;
        padding: 40px;
        font-family: "Inter", sans-serif;
        background: #eaf2ff;
        color: #2c3e50;
    }

    .container {
        max-width: 500px;
        margin: auto;
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #1e3c72;
    }

    label {
        font-size: 14px;
        font-weight: 600;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin: 8px 0 16px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    .btn-submit {
        width: 100%;
        padding: 12px;
        background: #1e88e5;
        color: white;
        border-radius: 8px;
        font-size: 15px;
        cursor: pointer;
        border: none;
    }

    .btn-submit:hover {
        background: #0d6efd;
    }

    .btn-back {
        display: block;
        text-align: center;
        margin-top: 12px;
        text-decoration: none;
        color: #1e88e5;
        font-size: 14px;
    }
</style>
</head>

<body>

<div class="container">
    <h2>Edit Data User</h2>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" value="<?= $data['username']; ?>" required>

        
        <label>Email</label>
        <input type="email" name="email" value="<?= $data['email']; ?>" required>

        <label>Password Baru (opsional)</label>
        <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah">

        <label>Level User</label>
        <select name="level" required>
            <option value="user" <?= $data['level']=='user'?'selected':''; ?>>User</option>
            <option value="pegawai" <?= $data['level']=='pegawai'?'selected':''; ?>>Pegawai</option>
            <option value="admin" <?= $data['level']=='admin'?'selected':''; ?>>Admin</option>
        </select>

        <button class="btn-submit" name="update">Simpan Perubahan</button>
        <a href="totalpegawai.php" class="btn-back">← Kembali</a>
    </form>
</div>

</body>
</html>
