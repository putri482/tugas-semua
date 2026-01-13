<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Tambah Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Tambah Data Biro</h1>
<form method="POST">
<label>Nama Paket</label>
<input type="text" name="nama_paket" required>


<label>Harga Paket</label>
<input type="number" name="harga_paket" required>


<label>Kuota</label>
<input type="number" name="kuota" required>


<label>Jadwal</label>
<input type="date" name="jadwal" required>


<button type="submit" class="btn">Simpan</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$nama = $_POST['nama_paket'];
$harga = $_POST['harga_paket'];
$kuota = $_POST['kuota'];
$jadwal = $_POST['jadwal'];


mysqli_query($conn, "INSERT INTO biro (nama_paket, harga_paket, kuota, jadwal) VALUES ('$nama','$harga','$kuota','$jadwal')");
header('Location: index.php');
}
?>
</body>
</html>