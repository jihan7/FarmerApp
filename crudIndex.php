<!DOCTYPE html>
<html>
<head>
	<title>CRUD PHP dan MySQLi - WWW.MALASNGODING.COM</title>
	        <link rel="stylesheet" href="styleCrud.css">
</head>
<body>
 
	
	<br/>
	<a href="crudTambah.php" class="crud">+ TAMBAH BARANG</a>
	<br/>
	<br/>
	<table border="1">
		<tr>
			<th>NO</th>
			<th>Tanggal</th>
			<th>Nama</th>
			<th>Jumlah</th>
			<th>OPSI</th>
			<th>PRINT</th>
			
		</tr>
		<?php 
		include 'koneksii.php';
		$no = 1;
		$data = mysqli_query($koneksi,"select * from barang");
		while($d = mysqli_fetch_array($data)){
			?>
			<tr>
				<td><?php echo $no++; ?></td>
				<td><?php echo $d['tanggal']; ?></td>
				<td><?php echo $d['nama']; ?></td>
				<td><?php echo $d['jumlah']; ?></td>
				<td>
					<a href="crudEdit.php?id=<?php echo $d['ID']; ?>">EDIT</a> 
					<a href="crudHapus.php?id=<?php echo $d['ID']; ?>">HAPUS</a>
				</td>
			</tr>
			<?php 
		}
		?>
	</table>
</body>
</html>