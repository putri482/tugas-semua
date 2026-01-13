<?php include 'config.php'; ?>
<?php
$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM biro WHERE id=$id");
$data = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Data</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Edit Data Biro</h1>
<form method="POST">
<label>Nama Paket</label>
<input type="text" name="nama_paket" value="<?php echo $data['nama_paket']; ?>" required>


<label>Harga Paket</label>
<input type="number" name="harga_paket" value="<?php echo $data['harga_paket']; ?>" required>


<label>Kuota</label>
<input type="number" name="kuota" value="<?php echo $data['kuota']; ?>" required>


<label>Jadwal</label>
<input type="date" name="jadwal" value="<?php echo $data['jadwal']; ?>" required>


<button type="submit" class="btn">Update</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$nama = $_POST['nama_paket'];
$harga = $_POST['harga_paket'];
$kuota = $_POST['kuota'];
$jadwal = $_POST['jadwal'];


mysqli_query($conn, "UPDATE biro SET nama_paket='$nama', harga_paket='$harga', kuota='$kuota', jadwal='$jadwal' WHERE id=$id");
header('Location: index.php');
}
?>
</body>
</html>