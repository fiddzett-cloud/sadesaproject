<?php 
include 'koneksi.php';

$id = $_GET['id'];

$hapus = mysqli_query($koneksi, "DELETE FROM surat_pengajuan WHERE id='$id'");

if ($hapus) {
    echo "<script>alert('Data berhasil dihapus!');window.location='suratmasuk.php';</script>";
} else {
    echo "<script>alert('Gagal menghapus data');window.location='suratmasuk.php';</script>";
}
?>
