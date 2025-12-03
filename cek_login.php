<?php 
// mengaktifkan session pada php
session_start();
 
// menghubungkan php dengan koneksi database
include 'koneksii.php';
 
// menangkap data yang dikirim dari form login
$username = $_POST['username'];
$password = $_POST['password'];
 
 
// menyeleksi data user dengan username dan password yang sesuai
$login = mysqli_query($koneksii,"select * from user where username='$username' and password='$password'");
// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($login);
 
// cek apakah username dan password di temukan pada database
if($cek > 0){
 
	$data = mysqli_fetch_assoc($login);
 
	// cek jika user login sebagai admin
	if($data['level']=="admin"){
 
		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "admin";
		// alihkan ke halaman dashboard admin
		header("location:halaman_admin.php");
 
	// cek jika user login sebagai pegawai
	}else if($data['level']=="petani"){
		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "petani";
		// alihkan ke halaman dashboard pegawai
		header("location:halaman_petani.php");
 
	// cek jika user login sebagai pengurus
	}else if($data['level']=="sales"){
		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "sales";
		// alihkan ke halaman dashboard pengurus
		header("location:halaman_sales.php");
 
	}else if($data['level']=="pengguna"){
		// buat session login dan username
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "pengguna";
		// alihkan ke halaman dashboard pengurus
		header("location:indexxx.php");
 
	}
	else{
 
		// alihkan ke halaman login kembali
		header("location:indexxx.php?pesan=gagal");
	}	
}else{
	header("location:indexxx.php?pesan=gagal");
}
 
?>