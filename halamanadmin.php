<!DOCTYPE html>
<html>
<head>
	<title>Halaman admin - www.malasngoding.com</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
     <link rel="stylesheet" href="styleAdmin.css">
     <link rel="stylesheet" href="fontawesome-free-7.0.1-web/css/all.min.css">

</head>
<body>

<?php 
session_start();

// Cek apakah sudah login
if($_SESSION['level']==""){
	header("location:index.php?pesan=gagal");
	exit;
}
?>

<!-- Modal popup -->
<div id="adminModal" class="modal">

  <!-- Konten popup -->
  <div class="modal-content">
    <span class="close">&times;</span>
    <h1>Halaman Admin</h1>
    <p>Halo <b><?php echo $_SESSION['username']; ?></b>, Anda telah login sebagai <b><?php echo $_SESSION['level']; ?></b>.</p>
    <a href="logout.php">LOGOUT</a>
    <br/><br/>
    
  </div>

</div>

<script>
// Ambil elemen modal & tombol close
var modal = document.getElementById("adminModal");
var span = document.getElementsByClassName("close")[0];

// Langsung tampilkan popup saat halaman dimuat
window.onload = function() {
  modal.style.display = "block";
}

// Ketika tombol "x" ditekan, tutup popup
span.onclick = function() {
  modal.style.display = "none";
}

// Ketika user klik di luar konten popup, tutup popup
window.onclick = function(event) {
  if (event.target == modal) {
    modal.style.display = "none";
  }
}
</script>
<!--navbar-->
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">SELAMAT DATANG ADMIN</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
  <div class="icon">
    <h5>
 <i class="fa-solid fa-envelope"></i>
 <i class="fa-solid fa-bell"></i>
 <i class="fa-solid fa-right-from-bracket"></i>
    </h5>
  </div>
</nav>
<br>
<!--card--->
<table style="margin: 0 auto; width: auto;">
     <td>
      <div class="card" style="width: 18rem;">
        <br>
        <img src="img/farmer.png" class="card-img-top mx-auto d-block" alt="..." style="width: 5rem;">
        <div class="card-body" style="text-align: center;">
          <h5 class="card-title">Petugas</h5>
          <p class="card-text">Dapat melakukan scan sampling dan reject pouch pada aplikasi.</p>
        </div>
      </div>
    </td>
        <td>
      <div class="card" style="width: 18rem;">
        <br>
        <img src="img/farmer.png" class="card-img-top mx-auto d-block" alt="..." style="width: 5rem;">
        <div class="card-body" style="text-align: center;">
          <h5 class="card-title">Petugas</h5>
          <p class="card-text">Dapat melakukan scan sampling dan reject pouch pada aplikasi.</p>
        </div>
      </div>
    </td>    <td>
      <div class="card" style="width: 18rem;">
        <br>
        <img src="img/farmer.png" class="card-img-top mx-auto d-block" alt="..." style="width: 5rem;">
        <div class="card-body" style="text-align: center;">
          <h5 class="card-title">Petugas</h5>
          <p class="card-text">Dapat melakukan scan sampling dan reject pouch pada aplikasi.</p>
        </div>
      </div>
    </td>    <td>
      <div class="card" style="width: 18rem;">
        <br>
        <img src="img/farmer.png" class="card-img-top mx-auto d-block" alt="..." style="width: 5rem;">
        <div class="card-body" style="text-align: center;">
          <h5 class="card-title">Petugas</h5>
          <p class="card-text">Dapat melakukan scan sampling dan reject pouch pada aplikasi.</p>
        </div>
      </div>
    </td>
</table>
<br>
<!---tombol tengah-->
<div style="display: flex; justify-content: center; align-items: center; flex-direction: row; padding: 20px; margin: 20px auto; max-width: 600px; border: 1px solid #ccc;">
  <button style="background-color: green; color: white; padding: 10px 20px; margin: 5px; border: none; border-radius: 5px;" onclick="window.location.href='hlmndata_tanaman.php'">Data Sayuran</button>
  <button style="background-color: green; color: white; padding: 10px 20px; margin: 5px; border: none; border-radius: 5px;">Penjualan</button>
  <button style="background-color: green; color: white; padding: 10px 20px; margin: 5px; border: none; border-radius: 5px;">Barang Masuk</button>
</div>
  
</body>
</html>