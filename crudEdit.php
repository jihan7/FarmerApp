<?php
include 'koneksii.php'; // Pastikan file koneksi bernama 'koneksi.php' (bukan 'koneksii.php')
$ID = $_GET['ID'];
$data = mysqli_query($koneksii,"select * from penjualan where ID='$ID'");
$d = mysqli_fetch_array($data); // Ambil data tunggal
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 500px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2, h3 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td {
            padding: 10px;
            vertical-align: top;
        }
        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            padding: 10px;
            font-size: 16px;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        a {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #007bff;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
   
    <div class="container">
        <h2>CRUD Data Penjualan</h2>
        <a href="hlmndata_penjualan.php">KEMBALI</a>
        <br/><br/>
        <h3>EDIT DATA PENJUALAN</h3>

        <form method="post" action="crudUpdate.php">
            <table>
                <tr>
                    <td colspan="2">
                        <input type="hidden" name="ID" value="<?php echo $d['ID']; ?>"> <!-- ID hidden, tidak perlu input -->
                    </td>
                </tr>
                <tr>
                    <td><label for="nama_produk">Nama Produk</label></td>
                    <td><input type="text" id="nama_produk" name="nama_produk" value="<?php echo $d['nama_produk']; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="jumlah">Jumlah (Kg)</label></td>
                    <td><input type="number" id="jumlah" name="jumlah" value="<?php echo $d['jumlah']; ?>" min="1" required></td>
                </tr>
                <tr>
                    <td><label for="harga">Harga (Rp)</label></td>
                    <td><input type="number" id="harga" name="harga" value="<?php echo $d['harga']; ?>" min="0" required></td>
                </tr>
                <tr>
                    <td><label for="tanggal">Tanggal</label></td>
                    <td><input type="date" id="tanggal" name="tanggal" value="<?php echo $d['tanggal']; ?>" required></td>
                </tr>
                <tr>
                    <td><label for="status">Status</label></td>
                    <td>
                        <select id="status" name="status" required>
                            <option value="Lunas" <?php if ($d['status'] == 'Lunas') echo 'selected'; ?>>Lunas</option>
                            <option value="Belum Lunas" <?php if ($d['status'] == 'Belum Lunas') echo 'selected'; ?>>Belum Lunas</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="SIMPAN"></td>
                </tr>
            </table>
        </form>
    </div>
</body>
</html>
