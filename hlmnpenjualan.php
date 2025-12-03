<?php
// Koneksi database
include 'koneksii.php';

// Pastikan koneksi berhasil
if (!$koneksii) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Query untuk mengambil semua data dari tabel tanaman
$query = "SELECT * FROM tanaman ORDER BY id DESC"; // Urutkan berdasarkan ID terbaru
$result = mysqli_query($koneksii, $query);

// Periksa apakah query berhasil
if (!$result) {
    die("Error mengambil data: " . mysqli_error($koneksii));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tanaman</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; padding: 5px 10px; border-radius: 4px; }
        .btn-tambah { background-color: #4CAF50; color: white; }
        .btn-edit { background-color: #2196F3; color: white; }
        .btn-hapus { background-color: #f44336; color: white; }
    </style>
</head>
<body>
    <h1>Data Tanaman</h1>
    
    <!-- Tombol Tambah Data -->
    <a href="form_tambah_tanaman.php" class="btn-tambah">Tambah Tanaman Baru</a>
    
    <!-- Tabel Data -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Tanaman</th>
                <th>Jenis</th>
                <th>Umur (Hari)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Loop untuk menampilkan data
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_tanaman']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['jenis']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['umur']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['status']) . "</td>";
                    echo "<td>";
                    echo "<a href='form_edit_tanaman.php?id=" . $row['id'] . "' class='btn-edit'>Edit</a> ";
                    echo "<a href='hapus_tanaman.php?id=" . $row['id'] . "' class='btn-hapus' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>";
                    echo "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data tanaman.</td></tr>";
            }
            ?>
        </tbody>
    </table>
    
    <!-- Tutup koneksi -->
    <?php mysqli_close($koneksii); ?>
</body>
</html>
