<?php 
// Koneksi database
include 'koneksii.php';

// Pastikan koneksi berhasil (opsional, tapi disarankan untuk debugging)
if (!$koneksii) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Menangkap data yang dikirim dari form dengan validasi dasar
$ID          = trim($_POST['ID'] ?? '');
$nama_produk = trim($_POST['nama_produk'] ?? '');
$jumlah      = trim($_POST['jumlah'] ?? '');
$harga       = trim($_POST['harga'] ?? '');
$tanggal     = trim($_POST['tanggal'] ?? '');
$status      = trim($_POST['status'] ?? '');

// Validasi sederhana: Pastikan field tidak kosong
if (empty($nama_produk) || empty($jumlah) || empty($harga) || empty($tanggal) || empty($status)) {
    die("Semua field harus diisi. <a href='form_tambah.php'>Kembali</a>");
}

// Menggunakan prepared statement untuk keamanan (mencegah SQL injection)
$stmt = mysqli_prepare($koneksii, "INSERT INTO penjualan (nama_produk, jumlah, harga, tanggal, status) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    die("Error preparing statement: " . mysqli_error($koneksii));
}

// Bind parameter (sesuaikan tipe data: s = string, i = integer, d = double)
mysqli_stmt_bind_param($stmt, "siids", $nama_produk, $jumlah, $harga, $tanggal, $status);

// Eksekusi query
if (mysqli_stmt_execute($stmt)) {
    // Jika berhasil, redirect ke halaman utama
    header("Location: hlmndata_penjualan.php");
    exit(); // Pastikan script berhenti setelah redirect
} else {
    // Jika gagal, tampilkan error (untuk debugging; hapus di production)
    die("Error inserting data: " . mysqli_stmt_error($stmt) . ". <a href='form_tambah.php'>Kembali</a>");
}

// Tutup statement dan koneksi


?>
