<?php 
// koneksi database
include 'koneksii.php';
 
// menangkap data id yang di kirim dari url
$ID = $_GET['ID'];
 
 
// menghapus data dari database
mysqli_query($koneksii,"delete from penjualan where ID='$ID'");
 
// mengalihkan halaman kembali ke index.php
header("location:hlmndata_penjualan.php");
 
?>