<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edukasi - Farmer App</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; }
        header { background-color: #4CAF50; color: white; padding: 20px; text-align: center; }
        nav { background-color: #333; color: white; padding: 10px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background-color: white; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .article { margin-bottom: 20px; padding: 15px; border-bottom: 1px solid #ddd; }
        .article h3 { color: #4CAF50; }
        .article img { max-width: 100%; height: auto; border-radius: 4px; }
        .categories { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; }
        .category { background-color: #e7f3e7; padding: 10px; border-radius: 4px; cursor: pointer; }
        .category:hover { background-color: #c8e6c9; }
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
        <a href="edukasi.php">Edukasi</a>
        <a href="pupuk_bersubsidi.php">Pupuk Bersubsidi</a>
        <a href="#kontak">Kontak</a>
    </nav>
    <div class="container" id="edukasi">
        <h2>Edukasi Pertanian</h2>
        <p>Halaman ini menyediakan berbagai artikel, tips, dan panduan untuk membantu petani meningkatkan produktivitas dan keberlanjutan pertanian. Pilih kategori di bawah untuk mempelajari lebih lanjut.</p>
        
        <div class="categories">
            <div class="category" onclick="filterArticles('teknik')">Teknik Bertani</div>
            <div class="category" onclick="filterArticles('hama')">Pengelolaan Hama</div>
            <div class="category" onclick="filterArticles('pupuk')">Penggunaan Pupuk</div>
            <div class="category" onclick="filterArticles('irigasi')">Irigasi dan Air</div>
            <div class="category" onclick="filterArticles('sustainable')">Pertanian Berkelanjutan</div>
        </div>
        
        <div id="articles">
            <div class="article" data-category="teknik">
                <h3>Teknik Rotasi Tanaman untuk Meningkatkan Kesuburan Tanah</h3>
                <img src="https://via.placeholder.com/400x200?text=Rotasi+Tanaman" alt="Rotasi Tanaman">
                <p>Rotasi tanaman adalah metode menanam tanaman berbeda secara bergantian di lahan yang sama untuk mencegah penyakit, mengurangi kebutuhan pupuk, dan meningkatkan kesuburan tanah. Pelajari cara menerapkannya di sini.</p>
                <a href="#">Baca Selengkapnya</a>
            </div>
            
            <div class="article" data-category="hama">
                <h3>Mengatasi Hama Wereng pada Padi Secara Alami</h3>
                <img src="https://via.placeholder.com/400x200?text=Hama+Wereng" alt="Hama Wereng">
                <p>Hama wereng dapat merusak tanaman padi. Gunakan metode alami seperti tanaman pendamping dan predator alami untuk mengendalikannya tanpa bahan kimia berlebih.</p>
                <a href="#">Baca Selengkapnya</a>
            </div>
            
            <div class="article" data-category="pupuk">
                <h3>Panduan Penggunaan Pupuk Organik untuk Tanaman</h3>
                <img src="https://via.placeholder.com/400x200?text=Pupuk+Organik" alt="Pupuk Organik">
                <p>Pupuk organik membantu meningkatkan struktur tanah dan nutrisi jangka panjang. Pelajari jenis pupuk organik dan cara aplikasinya yang tepat.</p>
                <a href="#">Baca Selengkapnya</a>
            </div>
            
            <div class="article" data-category="irigasi">
                <h3>Sistem Irigasi Tetes untuk Efisiensi Air</h3>
                <img src="https://via.placeholder.com/400x200?text=Irigasi+Tetes" alt="Irigasi Tetes">
                <p>Irigasi tetes menghemat air hingga 50% dibandingkan metode tradisional. Temukan cara instalasi dan manfaatnya untuk pertanian Anda.</p>
                <a href="#">Baca Selengkapnya</a>
            </div>
            
            <div class="article" data-category="sustainable">
                <h3>Praktik Pertanian Berkelanjutan untuk Masa Depan</h3>
                <img src="https://via.placeholder.com/400x200?text=Pertanian+Berkelanjutan" alt="Pertanian Berkelanjutan">
                <p>Pertanian berkelanjutan melibatkan penggunaan sumber daya yang bijak untuk melindungi lingkungan. Eksplorasi tips seperti agroforestry dan pengurangan limbah.</p>
                <a href="#">Baca Selengkapnya</a>
            </div>
        </div>
    </div>
    <footer>
        <p>&copy; 2023 Farmer App. Hak Cipta Dilindungi.</p>
    </footer>
    
    <script>
        function filterArticles(category) {
            const articles = document.querySelectorAll('.article');
            articles.forEach(article => {
                if (article.getAttribute('data-category') === category || category === '') {
                    article.style.display = 'block';
                } else {
                    article.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>
