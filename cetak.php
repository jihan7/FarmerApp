<!DOCTYPE html>
<html>
<head>
	<title>CETAK PRINT DATA DARI DATABASE DENGAN PHP - WWW.MALASNGODING.COM</title>
</head>
<body>
 
	<center>
		<h2>DATA LAPORAN BARANG</h2>
	</center>
 
	<?php 
	include 'koneksii.php';
	?>
 
	<table border="1" style="width: 100%">
		<tr>  <!-- Header tabel -->
			<th>#</th>
			<th>Nama Produk</th>
			<th>Jumlah</th>
			<th>Harga (Rp)</th>
			<th>Tanggal</th>
			<th>Status</th>
			<th>Aksi</th>  <!-- Opsional untuk cetak, bisa dihapus jika tidak perlu -->
		</tr>
		<?php 
		$no = 1;
		$sql = mysqli_query($koneksii,"select * from penjualan");
		while($data = mysqli_fetch_array($sql)){
		?>
		<tr>
			<td><?php echo $no++; ?></td>
			<td><?php echo $data['nama_produk']; ?></td>
			<td><?php echo $data['jumlah']; ?> Kg</td>  <!-- Tambah satuan -->
			<td><?php echo number_format($data['harga']); ?></td>  <!-- Format angka -->
			<td><?php echo $data['tanggal']; ?></td>
			<td>
				<?php 
				// Tambah logika status (sesuai kode sebelumnya)
				if (isset($data['status']) && $data['status'] == "Lunas") {
					echo "Lunas";
				} else {
					echo "Belum Lunas";
				}
				?>
			</td>
			<td>-</td>  <!-- Kosongkan aksi untuk cetak, atau hapus kolom jika tidak perlu -->
		</tr>
		<?php 
		}
		?>
	</table>
 
	<script>
		window.print();
	</script>
 
</body>
</html>
