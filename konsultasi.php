<?php
   include 'koneksii.php';  // Koneksi database
    session_start();
   ?>

   <!DOCTYPE html>
   <html lang="id">
   <head>
       <meta charset="UTF-8">
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <title>Konsultasi Petani</title>
       <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
   </head>
   <body>
       <nav class="navbar navbar-expand-lg navbar-light bg-success">
           <div class="container-fluid">
               <a class="navbar-brand text-white" href="#">Konsultasi Petani</a>
               <div class="d-flex">
                   <a href="dashboard.php" class="btn btn-outline-light me-2">Dashboard</a>
                   <a href="logout.php" class="btn btn-outline-light">Logout</a>
               </div>
           </div>
       </nav>

       <div class="container mt-5">
           <h2 class="text-center mb-4">Forum Konsultasi</h2>

           <!-- Tombol Ajukan Pertanyaan -->
           <div class="text-end mb-3">
               <button class="btn btn-primary" onclick="document.getElementById('formKonsultasi').style.display='block'">Ajukan Pertanyaan</button>
           </div>

           <!-- Daftar Pertanyaan -->
           <div class="row">
               <?php
               $query = "SELECT * FROM konsultasi ORDER BY tanggal DESC";
       $result = mysqli_query($koneksii, $query);
               if (mysqli_num_rows($result) > 0) {
                   while ($row = mysqli_fetch_assoc($result)) {
                       echo '<div class="col-md-6 mb-4">';
                       echo '<div class="card">';
                       echo '<div class="card-body">';
                       echo '<h5 class="card-title">' . htmlspecialchars($row['judul']) . '</h5>';
                       echo '<p class="card-text">' . substr(htmlspecialchars($row['deskripsi']), 0, 100) . '...</p>';

                       echo '<a href="#" class="btn btn-sm btn-info ms-2">Lihat Detail</a>';
                       echo '</div></div></div>';
                   }
               } else {
                   echo '<p class="text-center">Belum ada pertanyaan.</p>';
               }
               ?>
           </div>

           <!-- Form Ajukan Pertanyaan (Modal) -->
           <div id="formKonsultasi" style="display: none;" class="mt-4">
               <div class="card">
                   <div class="card-header">Ajukan Pertanyaan Baru</div>
                   <div class="card-body">
                       <form method="post" action="tambah_konsultasi.php" enctype="multipart/form-data">
                           <div class="mb-3">
                               <label for="judul" class="form-label">Judul Pertanyaan</label>
                               <input type="text" name="judul" id="judul" class="form-control" required>
                           </div>
                           <div class="mb-3">
                               <label for="deskripsi" class="form-label">Deskripsi Masalah</label>
                               <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required></textarea>
                           </div>
                           <div class="mb-3">
                               <label for="kategori" class="form-label">Kategori</label>
                               <select name="kategori" id="kategori" class="form-select">
                                   <option value="Pupuk">Pupuk</option>
                                   <option value="Pest Control">Pest Control</option>
                                   <option value="Cuaca">Cuaca</option>
                                   <option value="Lainnya">Lainnya</option>
                               </select>
                           </div>
                           <div class="mb-3">
                               <label for="foto" class="form-label">Upload Foto (Opsional)</label>
                               <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                           </div>
                           <button type="submit" class="btn btn-success">Kirim Pertanyaan</button>
                           <button type="button" class="btn btn-secondary" onclick="document.getElementById('formKonsultasi').style.display='none'">Batal</button>
                       </form>
                   </div>
               </div>
           </div>
       </div>

       <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
   </body>
   </html>

 
   