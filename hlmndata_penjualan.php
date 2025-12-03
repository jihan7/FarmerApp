<?php
include 'koneksii.php';  // Pastikan file koneksi database ada
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Data Penjualan - Web Petani</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>


  <div class="container mt-5">
    <h2 class="mb-4 text-center">Data Penjualan</h2>

    <!-- Tombol Tambah Data Penjualan -->
    <div class="mb-3 text-end">
      <button class="btn btn-success" onclick="document.getElementById('formTambah').style.display='block'">Tambah Data Penjualan</button>
    </div>

    <!-- Tabel Data Penjualan -->
     
    <table class="table table-bordered table-striped">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Nama Produk</th>
          <th>Jumlah</th>
          <th>Harga (Rp)</th>
          <th>Tanggal</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $query = "SELECT * FROM penjualan ORDER BY tanggal DESC";
        $result = mysqli_query($koneksii, $query);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
                echo "<td>" . htmlspecialchars($row['jumlah']) . " Kg</td>";
                echo "<td>" . number_format($row['harga']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tanggal']) . "</td>";
                echo "<td>";
                if ($row['status'] == "Lunas") {
                    echo '<span class="badge bg-success">Lunas</span>';
                } else {
                    echo '<span class="badge bg-warning text-dark">Belum Lunas</span>';
                }
                echo "</td>";
                echo "<td>";
                echo "<a href='crudHapus.php?id=" . $row['ID'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus data?\");'>Hapus</a>";
                echo "<a href='crudEdit.php?id=" . $row['ID'] . "' class='btn btn-success btn-sm' onclick='return confirm(\"Yakin ingin mengedit data?\");'> Edit</a>";
                
                echo "<a href='cetak.php?id=" . $row['ID'] . "' class='btn btn-warning btn-sm' onclick='return confirm(\"Yakin ingin meng-Print data?\");'> Print</a>";
                
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7' class='text-center'>Data penjualan kosong.</td></tr>";
        }
        ?>
      </tbody>
    </table>

    
    <!-- Form Tambah Data Penjualan (tersembunyi, muncul saat tombol diklik) -->
    <div id="formTambah" style="display: none;" class="mt-4">
      <h3>Tambah Data Penjualan</h3>
      <form method="post" action="formTambah.php">
         <div class="mb-3">
          <label for="ID" class="form-label">ID</label>
          <input type="number" name="ID" id="ID" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="nama_produk" class="form-label">Nama Produk</label>
          <input type="text" name="nama_produk" id="nama_produk" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="jumlah" class="form-label">Jumlah (Kg)</label>
          <input type="number" name="jumlah" id="jumlah" class="form-control" min="1" required>
        </div>
        <div class="mb-3">
          <label for="harga" class="form-label">Harga (Rp)</label>
          <input type="number" name="harga" id="harga" class="form-control" min="0" required>
        </div>
        <div class="mb-3">
          <label for="tanggal" class="form-label">Tanggal</label>
          <input type="date" name="tanggal" id="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="status" class="form-label">Status</label>
          <select name="status" id="status" class="form-select" required>
            <option value="" disabled selected>Pilih status</option>
            <option value="Lunas">Lunas</option>
            <option value="Belum Lunas">Belum Lunas</option>
          </select>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <button type="button" class="btn btn-secondary" onclick="document.getElementById('formTambah').style.display='none'">Batal</button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
mysqli_close($koneksii);
?>
