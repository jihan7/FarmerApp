<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Home - Website Petani</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: #43ca62ff !important; /* Hijau untuk tema pertanian */
        }
        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }
        .navbar-nav .nav-link {
            color: white !important;
        }
        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 5px;
        }
        .hero-carousel img {
            height: 400px;
            object-fit: cover;
        }
        .stats-card {
            text-align: center;
            margin: 10px;
        }
        .product-card {
            margin: 10px;
            transition: transform 0.3s;
        }
        .product-card:hover {
            transform: scale(1.05);
        }
        .user-card {
            margin: 10px;
        }
        .jumbotron-custom {
            background-image: url('https://via.placeholder.com/1200x400/28a745/ffffff?text=Ladang+Hijau'); /* Ganti dengan gambar asli */
            background-size: cover;
            background-position: center;
            height: 400px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .jumbotron-custom .mask {
            background-color: rgba(0, 0, 0, 0.5);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        footer {
            background-color: #343a40;
            color: white;
            text-align: center;
            padding: 20px;
        }
        footer a {
            color: #ffc107;
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">FarmerApp</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="indexxx.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pupuk_bersubsidi.php">Pupuk Bersubsidi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="edukasi.php">Edukasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="konsultasi.php">konsultasi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Carousel -->
    <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/Hijau dan Putih Gradasi Poster Pasar Petani.png" class="d-block w-100 hero-carousel" alt="Buah Segar">
            </div>
            <div class="carousel-item">
                <img src="img/Download Farm Gardener Background Vector for free.jpg" class="d-block w-100 hero-carousel" alt="Ladang">
            </div>
            <div class="carousel-item">
                <img src="img/Poster Promosi Petani Lokal Kreatif Ilustrasi Kuning dan Hijau.png" class="d-block w-100 hero-carousel" alt="Pertanian">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Stats Cards -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <h4 class="card-title">500+</h4>
                        <h5>Total Client</h5>
                        <p>Deskripsi singkat tentang total client.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <h4 class="card-title">100%</h4>
                        <h5>Fresh Food</h5>
                        <p>Produk segar langsung dari ladang.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <h4 class="card-title">500+</h4>
                        <h5>Pemasok</h5>
                        <p>Jaringan pemasok terpercaya.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="card-body">
                        <h4 class="card-title">500+</h4>
                        <h5>Edukasi & Solusi</h5>
                        <p>Solusi lengkap untuk petani lama & baru.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Produk Unggulan -->
    <div class="container my-5">
        <h2 class="text-center mb-4">PRODUK UNGGULAN</h2>
        <hr class="mx-auto" style="width: 50%;">
        <div class="row justify-content-center">
            <div class="col-md-3">
                <div class="card product-card">
                    <img src="img/download (1).jpg" class="card-img-top" alt="Produk 1">
                    <div class="card-body text-center">
                        <h5 class="card-title">Apel Segar</h5>
                        <p class="card-text">Rp 50.000/kg</p>
                        <a href="tambahkeranjang.php" class="btn btn-primary">Beli Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card product-card">
                    <img src="img/jagung.jpg" class="card-img-top" alt="Produk 2">
                    <div class="card-body text-center">
                        <h5 class="card-title">Jagung Manis</h5>
                        <p class="card-text">Rp 40.000/kg</p>
                        <a href="tambahkeranjang.php" class="btn btn-primary">Beli Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card product-card">
                    <img src="img/FAMILIFE (500 seeds) Red Sili Seeds for Planting_Red Chili Siling Labuyo Seeds.jpg" class="card-img-top" alt="Produk 3">
                    <div class="card-body text-center">
                        <h5 class="card-title">Cabe Merah</h5>
                        <p class="card-text">Rp 60.000/kg</p>
                        <a href="tambahkeranjang.php" class="btn btn-primary">Beli Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card product-card">
                    <img src="img/download (1).jpg" class="card-img-top" alt="Produk 4">
                    <div class="card-body text-center">
                        <h5 class="card-title">Sayur Hijau</h5>
                        <p class="card-text">Rp 30.000/kg</p>
                        <a href="tambahkeranjang.php" class="btn btn-primary">Beli Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengguna Aplikasi -->
    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <h1 class="text-center">Pengguna Aplikasi</h1>
                <p class="text-center">Terdapat beberapa tipe pengguna pada aplikasi FarmerApp</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card user-card text-center">
                    <br>
                    <img src="img/farmer.png" class="card-img-top mx-auto" alt="Petani" style="width: 5rem;">
                    <div class="card-body">
                        <h5 class="card-title">Petani</h5>
                        <p class="card-text">Dapat menghitung kebutuhan benih, pupuk, pestisida hingga analisa hasil panen.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card user-card text-center">
                    <br>
                    <img src="img/farmer.png" class="card-img-top mx-auto" alt="Sales" style="width: 5rem;">
                    <div class="card-body">
                        <h5 class="card-title">Sales</h5>
                        <p class="card-text">Dapat melihat daftar petani dan sahabat NK serta memantau kios dan trader dalam aplikasi.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card user-card text-center">
                    <br>
                    <img src="img/farmer.png" class="card-img-top mx-auto" alt="Trader" style="width: 5rem;">
                    <div class="card-body">
                        <h5 class="card-title">Trader</h5>
                        <p class="card-text">Dapat menampilkan jenis sayuran yang dijual dan menentukan harga jual.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card user-card text-center">
                    <br>
                    <img src="img/farmer.png" class="card-img-top mx-auto" alt="Petugas" style="width: 5rem;">
                    <div class="card-body">
                        <h5 class="card-title">Petugas</h5>
                        <p class="card-text">Dapat melakukan scan sampling dan reject pouch pada aplikasi.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card user-card text-center">
                    <br>
                    <img src="img/farmer.png" class="card-img-top mx-auto" alt="Kios" style="width: 5rem;">
                    <div class="card-body">
                        <h5 class="card-title">Kios</h5>
                        <p class="card-text">Dapat mendaftarkan produk yang dimiliki.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Jumbotron -->
    <div class="jumbotron-custom">
        <div class="mask">
            <div class="text-center">
                <h1>Self Pick Up</h1>
                <h4>Ingin tahu Obat dan Pupuk apa yang cocok untuk Anda? Bergabung dengan komunitas kami, Anda bisa konsultasi dengan ahli sekarang.</h4>
                <a class="btn btn-outline-light btn-lg" href="#!" role="button">Call to Action</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2025 Petani Sejahtera, All rights reserved.</p>
        <p><a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a></p>
    </footer>
</body>
</html>
