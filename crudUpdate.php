<?php 
// koneksi database
include 'koneksii.php';
 
// menangkap data yang di kirim dari form
$ID = $_POST['ID'];
$nama_produk = $_POST['nama_produk'];
$jumlah = $_POST['jumlah'];
$harga = $_POST[' harga'];
$tanggal = $_POST['tanggal'];
$status = $_POST['status'];
 
// update data ke database
mysqli_query($koneksii,"update penjualan set nama_produk='$nama_produk', jumlah='$jumlah', harga='$harga', tanggal='$tanggal', status='$status' where ID='$ID'");
 
// mengalihkan halaman kembali ke index.php
header("location:hlmndata_penjualan.php");
 
?>