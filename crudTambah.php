<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Tambah Data Barang</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f5f5f5;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  .container {
    background-color: #96C480; /* hijau muda */
    padding: 20px 40px;
    border-radius: 6px;
    box-shadow: 0 0 10px #1E5E00(0,0,0,0.1);
    width: 350px;
  }
  .container h2 {
    text-align: center;
    color: #1E5E00;
    margin-bottom: 20px;
  }
  form {
    display: grid;
    grid-template-columns: 80px 1fr;
    row-gap: 15px;
    align-items: center;
  }
  label {
    color: #1E5E00;
    font-weight: bold;
    text-align: right;
  }
  input[type="text"],
  input[type="number"],
  input[type="date"] {
    width: 100%;
    padding: 6px 10px;
    border: none;
    border-radius: 4px;
    background-color: #b2d8b2; /* warna hijau yang mendekati */
  }
  button {
    grid-column: 2 / 3;
    margin-top: 15px;
    width: 100px;
    padding: 8px 0;
    background-color: #b2d8b2;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    color: #1E5E00;
  }
  button:hover {
    background-color: #1E5E00;
  }
</style>
</head>
<body>
  <div class="container">
    <h2>TAMBAH DATA BARANG</h2>
    <form method="post" action="crudTambahAksi.php">
      <label for="tanggal">tanggal		:</label>
      <input id="tanggal" type="date" name="tanggal" />
      
      <label for="nama">nama		:</label>
      <input id="nama" type="text" name="nama" />
      
      <label for="jumlah">jumlah		:</label>
      <input id="jumlah" type="number" name="jumlah" />
      
      <button type="submit">simpan</button>
    </form>
  </div>
</body>
</html>