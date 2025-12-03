<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Hapus user
    mysqli_query($koneksi, "DELETE FROM user WHERE id_user='$id'");
}

header("location:totalpegawai.php");
exit;
?>
