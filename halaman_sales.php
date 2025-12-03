   <?php
   include 'koneksii.php';
   session_start();
 ?>
   <!DOCTYPE html>
   <html lang="id">
   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>Dashboard Sales - Web Farmer</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
   </head>
   <body>
       <nav class="navbar navbar-expand-lg navbar-light bg-primary">
           <div class="container-fluid">
               <a class="navbar-brand text-white" href="#">Dashboard Sales</a>
               <div class="d-flex">
                   <span class="navbar-text text-white me-3">Selamat datang, Sales!</span>
                   <a href="logout.php" class="btn btn-outline-light">Logout</a>
               </div>
           </div>
       </nav>

       <div class="container mt-5">
           <h2 class="text-center mb-4">Ringkasan Penjualan</h2>

           <!-- Kartu Statistik -->
           <div class="row mb-4">
               <div class="col-md-4">
                   <div class="card text-center">
                       <div class="card-body">
                           <h5 class="card-title">Total Penjualan</h5>
                           <h4 class="card-title">500+</h4>
                       </div>
                   </div>
               </div>
               <div class="col-md-4">
                   <div class="card text-center">
                       <div class="card-body">
                           <h5 class="card-title">Total Pelanggan</h5>
                          <h4 class="card-title">500+</h4>
                       </div>
                   </div>
               </div>
               <div class="col-md-4">
                   <div class="card text-center">
                       <div class="card-body">
                           <h5 class="card-title">Pendapatan Bulan Ini</h5>
                           <h4 class="card-title">Rp 775.000.000</h4>
                       </div>
                   </div>
               </div>
           </div>

           <!-- Menu Navigasi -->
           <h3 class="mb-3">Menu Sales</h3>
           <div class="row">
               <div class="col-md-4 mb-3">
                   <div class="card">
                       <div class="card-body text-center">
                           <h5>Data Penjualan</h5>
                           <p>Lihat dan kelola penjualan</p>
                           <a href="data_penjualan.php" class="btn btn-primary">Buka</a>
                       </div>
                   </div>
               </div>
               <div class="col-md-4 mb-3">
                   <div class="card">
                       <div class="card-body text-center">
                           <h5>Data Pelanggan</h5>
                           <p>Kelola daftar pelanggan</p>
                           <a href="data_pelanggan.php" class="btn btn-primary">Buka</a>
                       </div>
                   </div>
               </div>
               <div class="col-md-4 mb-3">
                   <div class="card">
                       <div class="card-body text-center">
                           <h5>Laporan</h5>
                           <p>Export laporan penjualan</p>
                           <a href="laporan_sales.php" class="btn btn-primary">Buka</a>
                       </div>
                   </div>
               </div>
           </div>

           <!-- Aksi Cepat -->
           <div class="text-center mt-4">
               <button class="btn btn-success me-2" onclick="window.location.href='tambah_penjualan.php'">Tambah Penjualan</button>
               <button class="btn btn-info" onclick="window.location.href='tambah_pelanggan.php'">Tambah Pelanggan</button>
           </div>
       </div>

       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
   </body>
   </html>

   <?php
   mysqli_close($koneksii);
   ?>
   