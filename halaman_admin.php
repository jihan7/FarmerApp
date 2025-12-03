<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Farmer</title>
       <link rel="stylesheet" href="styleadmin2.css">
       <!--
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #eaf4e1;
            color: #333;
        }
        header {
            background-color: #4caf50;
            color: white;
            padding: 15px;
            text-align: center;
        }
        nav {
            background-color: #2e7d32;
            padding: 10px;
            display: flex;
            gap: 15px;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .container {
            padding: 20px;
        }
        .cards {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        .card {
            background: white;
            border-radius: 6px;
            padding: 20px;
            flex: 1 1 250px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .card h3 {
            margin-top: 0;
            margin-bottom: 15px;
            color: #4caf50;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 8px 12px;
            text-align: left;
        }
        footer {
            text-align: center;
            font-size: 0.9rem;
            color: #777;
            padding: 15px;
            margin-top: 40px;
            background: #d0e8d0;
        }
    </style>-->
</head>
<body>
    <header>
        <h1>Dashboard Farmer</h1>
    </header>
    <nav>
        <a href="halaman_admin.php">Beranda</a>
        <a href="hlmndata_penjualan.php">Penjualan</a>
        <a href="#">Profil</a>
        <a href="index.php">logout</a>
    </nav>
    <div class="container">
        <div class="cards">
            <div class="card">
                <h3>Jumlah Tanaman</h3>
                <p>1200 tanaman aktif</p>
            </div>
            <div class="card">
                <h3>Cuaca Hari Ini</h3>
                <p>Cerah, 31°C</p>
            </div>
            <div class="card">
                <h3>Pendapatan Bulanan</h3>
                <p>Rp 15.000.000,-</p>
            </div>
        </div>

    
    <footer>
        &copy; 2024 Farmer Web. All rights reserved.
    </footer>
</body>
</html>
