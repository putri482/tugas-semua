<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Data Biro</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Data Biro</h1>
<a href="tambah.php" class="btn">Tambah Data</a>
<table>
<tr>
<th>ID</th>
<th>Nama Paket</th>
<th>Harga Paket</th>
<th>Kuota</th>
<th>Jadwal</th>
<th>Aksi</th>
</tr>
<?php
$result = mysqli_query($conn, "SELECT * FROM biro ORDER BY id DESC");
while ($row = mysqli_fetch_assoc($result)) {
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['nama_paket']}</td>
<td>{$row['harga_paket']}</td>
<td>{$row['kuota']}</td>
<td>{$row['jadwal']}</td>
<td>
<a href='edit.php?id={$row['id']}'>Edit</a> |
<a href='hapus.php?id={$row['id']}' onclick='return confirmDelete()'>Hapus</a>
</td>
</tr>";
}
?>
</table>
<script src="script.js"></script>
</body>
</html>