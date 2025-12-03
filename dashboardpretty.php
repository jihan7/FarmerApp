<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD ADMIN - Enhanced</title>
    <link rel="stylesheet" href="style_dashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="sidebar">
        <h2>CHALLOW ADMIN</h2>
        <a href="#dashboard">Dashboard</a>
        <a href="tambah.php">Tambah Data Karyawan</a>
        <a href="cetak1.php" target="_blank">Cetak Laporan</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="dashboard-header">
            <h1>HALAMAN DATA KARYAWAN & ADMIN</h1>
            <p>Kelola data dengan mudah dan efisien.</p>
        </div>

        <div class="stats-grid">
            <?php
            include 'koneksi.php';
            // Hitung total user
            $total_user = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user");
            $total = mysqli_fetch_assoc($total_user)['total'];

            // Hitung total admin
            $total_admin = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user WHERE level='admin'");
            $admin = mysqli_fetch_assoc($total_admin)['total'];

            // Hitung total karyawan
            $total_karyawan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM user WHERE level='karyawan'");
            $karyawan = mysqli_fetch_assoc($total_karyawan)['total'];
            ?>
            <div class="stat-card">
                <h3>Total User</h3>
                <p><?php echo $total; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Admin</h3>
                <p><?php echo $admin; ?></p>
            </div>
            <div class="stat-card">
                <h3>Total Karyawan</h3>
                <p><?php echo $karyawan; ?></p>
            </div>
        </div>

        <div class="chart-container">
            <h3>Distribusi Level User</h3>
            <canvas id="userChart"></canvas>
        </div>

        <div class="table-container">
            <h3>Data Karyawan & Admin</h3>
            <div class="search-bar">
                <input type="text" id="searchInput" placeholder="Cari berdasarkan nama, username, atau level...">
            </div>
            <table id="userTable">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Level</th>
                        <th>Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi,"SELECT * FROM user");
                    while($d = mysqli_fetch_array($data)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $d['nama']; ?></td>
                            <td><?php echo $d['username']; ?></td>
                            <td><?php echo $d['pasword']; ?></td>
                            <td><?php echo $d['level']; ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn-custom btn-edit">Edit</a>
                                <a href="#" onclick="confirmDelete(<?php echo $d['id']; ?>)" class="btn-custom btn-delete">Hapus</a>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                </tbody>
            </table>
            <div class="pagination">
                <!-- Pagination akan ditambahkan jika diperlukan -->
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Konfirmasi Hapus</h3>
            <p>Apakah Anda yakin ingin menghapus data ini?</p>
            <button onclick="deleteUser()" class="btn-custom btn-delete">Hapus</button>
            <button onclick="closeModal()" class="btn-custom">Batal</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script_dashboard.js"></script>
</body>
</html>


css
/* Menggunakan dan memperluas elemen CSS yang diberikan */
:root {
    /* Colors */
    --white-color: #fff;
    --dark-color: #c4dfab;
    --secondary-color: #ffffff;
    --light-pink-color: #faf4f5;
    --medium-gray-color: #ccc;
    --primary-color: #bbe9bc;

    /* Font Sizes */
    --font-size-s: 0.9rem;
    --font-size-n: 1rem;
    --font-size-m: 1.12rem;
    --font-size-l: 1.5rem;
    --font-size-xl: 2rem;
    --font-size-xxl: 2.3rem;

    /* Font Weights */
    --font-weight-normal: 400;
    --font-weight-medium: 500;
    --font-weight-semibold: 600;
    --font-weight-bold: 700;

    /* Border Radius */
    --border-radius-s: 8px;
    --border-radius-m: 16px;
    --border-radius-circle: 50%;

    /* Max Width */
    --site-max-width: 1300px;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: #f9f9f9;
    margin: 0;
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 250px;
    background-color: #4a7c2b;
    color: white;
    padding: 20px;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: var(--border-radius-s);
}

.sidebar a:hover {
    background-color: #3a5c1b;
}

.main-content {
    margin-left: 250px;
    padding: 20px;
    flex: 1;
}

.dashboard-header {
    text-align: center;
    margin-bottom: 30px;
}

.dashboard-header h1 {
    font-size: var(--font-size-xl);
    color: #4a7c2b;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background-color: var(--primary-color);
    border-radius: var(--border-radius-m);
    padding: 20px;
    text-align: center;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.stat-card h3 {
    font-size: var(--font-size-l);
    margin-bottom: 10px;
}

.stat-card p {
    font-size: var(--font-size-m);
    font-weight: var(--font-weight-bold);
}

.chart-container {
    background-color: white;
    border-radius: var(--border-radius-m);
    padding: 20px;
    margin-bottom: 30px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.table-container {
    background-color: white;
    border-radius: var(--border-radius-m);
    padding: 20px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.search-bar {
    margin-bottom: 20px;
}

.search-bar input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: var(--border-radius-s);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

th {
    background-color: #f2f2f2;
}

.btn-custom {
    padding: 8px 12px;
    border: none;
    border-radius: var(--border-radius-s);
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    margin-right: 5px;
}

.btn-edit {
    background-color: #ffc107;
    color: white;
}

.btn-delete {
    background-color: #dc3545;
    color: white;
}

.pagination {
    margin-top: 20px;
    text-align: center;
}

.pagination a {
    padding: 8px 12px;
    margin: 0 2px;
    text-decoration: none;
    border: 1px solid #ddd;
    border-radius: var(--border-radius-s);
}

.pagination a.active {
    background-color: #4a7c2b;
    color: white;
}

.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.4);
}

.modal-content {
    background-color: white;
    margin: 15% auto;
    padding: 20px;
    border-radius: var(--border-radius-m);
    width: 80%;
    max-width: 400px;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
}

.close:hover {
    color: black;
    cursor: pointer;
}


js
// Chart.js untuk grafik
const ctx = document.getElementById('userChart').getContext('2d');
const userChart = new Chart(ctx, {
    type: 'pie',
    data: {
        labels: ['Admin', 'Karyawan'],
        datasets: [{
            data: [<?php echo $admin; ?>, <?php echo $karyawan; ?>], // Data dari PHP
            backgroundColor: ['#4a7c2b', '#c4dfab']
        }]
    }
});

// Pencarian real-time
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#userTable tbody tr');
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});

// Modal konfirmasi hapus
let deleteId;
function confirmDelete(id) {
    deleteId = id;
    document.getElementById('deleteModal').style.display = 'block';
}

function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

function deleteUser() {
    window.location.href = 'hapus.php?id=' + deleteId;
}

// Tutup modal jika klik di luar
window.onclick = function(event) {
    const modal = document.getElementById('deleteModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}