<?php
session_start();
// cek apakah yang mengakses halaman ini sudah login
if(!isset($_SESSION['level']) || $_SESSION['level'] != "admin"){
    header("location:index.php?pesan=gagal");
    exit;
}
include 'koneksi.php';

// Jika tombol submit ditekan
if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $level    = $_POST['level'];
    $password = $_POST['password'];


    $query = mysqli_query($koneksi, "INSERT INTO user (username, email, password, level) 
                                     VALUES ('$username', '$email', '$password', '$level')");

    if($query){
        echo "<script>
                alert('Pegawai berhasil ditambahkan!');
                window.location='totalpegawai.php';
              </script>";
    } else {
        echo "<script>alert('Gagal menambah user');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah User Baru</title>

<style>
    body{
        margin:0;
        padding:40px;
        font-family: "Inter", sans-serif;
        background:#eaf2ff;
    }
    .container{
        max-width:600px;
        margin:auto;
        background:#fff;
        padding:25px;
        border-radius:15px;
        box-shadow:0 5px 18px rgba(0,0,0,0.1);
    }
    h2{ 
        margin:0 0 20px; 
        color:#1e3c72;
        text-align:center;
    }
    label{
        font-size:14px;
        font-weight:600;
        margin-bottom:5px;
        display:block;
        color:#333;
    }
    input, select{
        width:100%;
        padding:10px 12px;
        margin-bottom:15px;
        border:1px solid #ccc;
        border-radius:8px;
        font-size:14px;
    }
    .btn-submit{
        width:100%;
        padding:12px;
        background:#1e88e5;
        color:white;
        border:none;
        border-radius:8px;
        cursor:pointer;
        font-size:15px;
        transition:.25s;
    }
    .btn-submit:hover{
        background:#0d6efd;
    }
    .back{
        display:inline-block;
        margin-top:15px;
        text-decoration:none;
        color:#1e88e5;
        font-size:14px;
    }
</style>
</head>
<body>

<div class="container">
    <h2>Tambah Pegawai Baru</h2>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Level User</label>
        <select name="level" required>
            <option value="user">User</option>
            <option value="pegawai">Pegawai</option>
            <option value="admin">Admin</option>
        </select>

        <button type="submit" href ="totalpegawai.php" name="submit" class="btn-submit">Tambah User</button>
        

        <a href="totalpegawai.php" class="back">← Kembali ke Daftar User</a>
    </form>

</div>

</body>
</html>
