   <?php
   include 'koneksii.php';
   session_start();
 
   ?>

   <!DOCTYPE html>
   <html lang="id">
   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>Dashboard Petani - Web Farmer</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
   </head>
   <body>
       <nav class="navbar navbar-expand-lg navbar-light bg-success">
           <div class="container-fluid">
               <a class="navbar-brand text-white" href="#">Dashboard Petani</a>
               <div class="d-flex">
                   <span class="navbar-text text-white me-3">Selamat datang, <?php echo htmlspecialchars($_SESSION['nama_petani'] ?? 'Petani'); ?>!</span>
                   <a href="logout.php" class="btn btn-outline-light">Logout</a>
               </div>
           </div>
       </nav>

       <div class="container mt-5">
           <h2 class="text-center mb-4">Ringkasan Aktivitas Anda</h2>

           <!-- Kartu Statistik -->
           <div class="row mb-4">
               <div class="col-md-4">
                   <div class="card text-center">
                       <div class="card-body">
                           <h5 class="card-title">Total Tanaman</h5>
                           <p class="card-text display-4"></p>
                           <a href="data_tanaman.php" class="btn btn-primary">Lihat Tanaman</a>
                       </div>
                   </div>
               </div>
               <div class="col-md-4">
                   <div class="card text-center">
                       <div class="card-body">
                           <h5 class="card-title">Total Penjualan</h5>
                            <p class="card-text display-4"></p>
                           <a href="data_penjualan.php" class="btn btn-primary">Lihat Penjualan</a>
                       </div>
                   </div>
               </div>
               <div class="col-md-4">
                   <div class="card text-center">
                       <div class="card-body">
                           <h5 class="card-title">Konsultasi Menunggu</h5>
                           <p class="card-text display-4"></p>
                           <a href="konsultasi.php" class="btn btn-primary">Lihat Konsultasi</a>
                       </div>
                   </div>
               </div>
</br>
               <div class="col-md-4">
                   <div class="card text-center">
                       <div class="card-body">
                           <h5 class="card-title">Cuaca</h5>
                           <p class="card-text display-4"></p>
                           <a href="https://share.google/9g0iyRNV8FVg9SqbC" class="btn btn-primary">Lihat Cuaca</a>
                       </div>
                   </div>
               </div>
           </div>

           <!-- Menu Navigasi -->
           <h3 class="mb-3">Menu Utama</h3>
           <div class="row">
               <div class="col-md-3 mb-3">
                   <div class="card">
                       <div class="card-body text-center">
                           <h5>Data Tanaman</h5>
                           <p>Kelola tanaman Anda</p>
                           <a href="data_tanaman.php" class="btn btn-success">Buka</a>
                       </div>
                   </div>
               </div>
               <div class="col-md-3 mb-3">
                   <div class="card">
                       <div class="card-body text-center">
                           <h5>Data Penjualan</h5>
                           <p>Lihat riwayat penjualan</p>
                           <a href="data_penjualan.php" class="btn btn-success">Buka</a>
                       </div>
                   </div>
               </div>
               <div class="col-md-3 mb-3">
                   <div class="card">
                       <div class="card-body text-center">
                           <h5>Konsultasi</h5>
                           <p>Ajukan pertanyaan ke ahli</p>
                           <a href="konsultasi.php" class="btn btn-success">Buka</a>
                       </div>
                   </div>
               </div>
               <div class="col-md-3 mb-3">
                   <div class="card">
                       <div class="card-body text-center">
                           <h5>Pupuk Bersubsidi</h5>
                           <p>Daftar pupuk subsidi</p>
                           <a href="pupuk_bersubsidi.php" class="btn btn-success">Buka</a>
                       </div>
                   </div>
               </div>
           </div>

           <!-- Aksi Cepat -->
           <div class="text-center mt-4">
               <button class="btn btn-primary me-2" onclick="window.location.href='tambah_tanaman.php'">Tambah Tanaman Baru</button>
               <button class="btn btn-secondary" onclick="window.location.href='konsultasi.php'">Ajukan Konsultasi</button>
           </div>
       </div>

       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
   </body>
   </html>

   <?php
   mysqli_close($koneksii);
   ?>
   