<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pupuk Bersubsidi - Farmer App</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
        nav { background-color: #333; color: white; padding: 10px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background-color: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #4CAF50; }
        form { display: flex; flex-direction: column; }
        label { margin-top: 10px; }
        input, select, button { padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
        button { background-color: #4CAF50; color: white; cursor: pointer; }
        button:hover { background-color: #45a049; }
        footer { text-align: center; padding: 10px; background-color: #333; color: white; margin-top: 20px; }
    </style>
</head>
<body>
    <header>
        <h1>Farmer App</h1>
        <p>Aplikasi untuk Petani Indonesia</p>
    </header>
    <nav>
        <a href="indexxx.php">Beranda</a>
        <a href="pupuk_bersubsidi.php">Pupuk Bersubsidi</a>
        <a href="edukasi.php">Edukasi</a>
        <a href="#kontak">Kontak</a>
    </nav>
    <div class="container" id="pupuk">
        <h2>Pupuk Bersubsidi</h2>
        <p>Pupuk bersubsidi adalah program pemerintah untuk membantu petani mendapatkan pupuk dengan harga terjangkau. Melalui Farmer App, Anda dapat mengajukan permohonan pupuk bersubsidi secara mudah dan transparan.</p>
        
        <h3>Informasi Pupuk Bersubsidi</h3>
        <ul>
            <li><strong>Jenis Pupuk:</strong> Urea, SP-36, ZA, NPK, Organik.</li>
            <li><strong>Kuota:</strong> Berdasarkan luas lahan dan jenis tanaman.</li>
            <li><strong>Syarat:</strong> Memiliki kartu tani, lahan pertanian aktif, dan terdaftar di e-RDKK.</li>
            <li><strong>Cara Mendapatkan:</strong> Ajukan melalui aplikasi ini atau kios resmi.</li>
        </ul>
        
        <h3>Ajukan Pupuk Bersubsidi</h3>
        <form action="/submit" method="post">
            <label for="nama">Nama Lengkap:</label>
            <input type="text" id="nama" name="nama" required>
            
            <label for="nik">NIK:</label>
            <input type="text" id="nik" name="nik" required>
            
            <label for="alamat">Alamat Lahan:</label>
            <input type="text" id="alamat" name="alamat" required>
            
            <label for="luas">Luas Lahan (ha):</label>
            <input type="number" id="luas" name="luas" step="0.01" required>
            
            <label for="jenis">Jenis Pupuk:</label>
            <select id="jenis" name="jenis" required>
                <option value="">Pilih Jenis</option>
                <option value="urea">Urea</option>
                <option value="sp36">SP-36</option>
                <option value="za">ZA</option>
                <option value="npk">NPK</option>
                <option value="organik">Organik</option>
            </select>
            
            <label for="tanaman">Jenis Tanaman:</label>
            <input type="text" id="tanaman" name="tanaman" required>
            
            <button type="submit">Ajukan Permohonan</button>
        </form>
        
        <p><em>Catatan: Pastikan data yang diisi akurat. Permohonan akan diverifikasi oleh pihak terkait.</em></p>
    </div>
    <footer>
        <p>&copy; 2023 Farmer App. Hak Cipta Dilindungi.</p>
    </footer>
</body>
</html>
