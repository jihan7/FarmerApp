<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Petani - Beranda</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            background-color: #f8f9fa;
        }
        header {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header .logo {
            font-size: 24px;
            font-weight: bold;
        }
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }
        nav ul li {
            margin-left: 20px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        nav ul li a:hover {
            background-color: #218838;
        }
        .hero {
            background-image: url('https://via.placeholder.com/1200x400/28a745/ffffff?text=Ladang+Petani'); /* Ganti dengan gambar ladang */
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        .hero h1 {
            font-size: 48px;
            margin: 0;
        }
        .hero p {
            font-size: 20px;
            margin: 10px 0;
        }
        .btn {
            background-color: #ffc107;
            color: #333;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .btn:hover {
            background-color: #e0a800;
        }
        .section {
            padding: 40px 20px;
            max-width: 1200px;
            margin: auto;
        }
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .product {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            overflow: hidden;
            text-align: center;
        }
        .product img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .product h3 {
            margin: 15px 0;
        }
        .product p {
            color: #28a745;
            font-weight: bold;
        }
        .about {
            background-color: #e9ecef;
            text-align: center;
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
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                text-align: center;
            }
            nav ul {
                margin-top: 10px;
            }
            .hero h1 {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">Petani Sejahtera</div>
        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#products">Produk</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#contact">Kontak</a></li>
                <li><a href="login.php" class="btn">Login</a></li>
            </ul>
        </nav>
    </header>

    <section id="home" class="hero">
        <div>
            <h1>Selamat Datang di Website Petani</h1>
            <p>Produk segar langsung dari ladang ke meja Anda</p>
            <a href="#products" class="btn">Lihat Produk</a>
        </div>
    </section>

    <section id="products" class="section">
        <h2 style="text-align: center; margin-bottom: 30px;">Produk Unggulan</h2>
        <div class="products">
            <div class="product">
                <img src="https://via.placeholder.com/300/28a745/ffffff?text=Apel+Segar" alt="Apel">
                <h3>Apel Segar</h3>
                <p>Rp 50.000/kg</p>
                <a href="beli.php?id=1" class="btn">Beli Sekarang</a>
            </div>
            <div class="product">
                <img src="https://via.placeholder.com/300/28a745/ffffff?text=Sayur+Hijau" alt="Sayur">
                <h3>Sayur Hijau</h3>
                <p>Rp 30.000/kg</p>
                <a href="beli.php?id=2" class="btn">Beli Sekarang</a>
            </div>
            <div class="product">
                <img src="https://via.placeholder.com/300/28a745/ffffff?text=Jagung+Manis" alt="Jagung">
                <h3>Jagung Manis</h3>
                <p>Rp 40.000/kg</p>
                <a href="beli.php?id=3" class="btn">Beli Sekarang</a>
            </div>
            <div class="product">
                <img src="https://via.placeholder.com/300/28a745/ffffff?text=Jeruk+Organik" alt="Jeruk">
                <h3>Jeruk Organik</h3>
                <p>Rp 60.000/kg</p>
                <a href="beli.php?id=4" class="btn">Beli Sekarang</a>
            </div>
        </div>
    </section>

    <section id="about" class="section about">
        <h2>Tentang Kami</h2>
        <p>Kami adalah kelompok petani yang berkomitmen menyediakan produk pertanian segar dan organik. Dari ladang hijau ke dapur Anda, dengan kualitas terbaik dan harga terjangkau.</p>
    </section>

    <footer>
        <p>&copy; 2023 Petani Sejahtera. Semua hak dilindungi.</p>
        <p>Kontak: <a href="mailto:info@petanisejahtera.com">info@petanisejahtera.com</a> | Telepon: 0812-3456-7890</p>
        <p>Ikuti kami: <a href="#">Facebook</a> | <a href="#">Instagram</a></p>
    </footer>

    <script>
        // Script sederhana untuk smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
