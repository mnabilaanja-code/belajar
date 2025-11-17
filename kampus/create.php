<?php 
include("../config.php");

if (isset($_POST['submit'])) {
    $nama = $_POST['nama_kampus'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO kampus(nama_kampus, alamat) VALUES('$nama', '$alamat')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kampus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Tambah Kampus</h2>

<form method="POST">
    <input type="text" name="nama_kampus" class="form-control mb-2" placeholder="Nama Kampus">
    <input type="text" name="alamat" class="form-control mb-2" placeholder="Alamat">
    <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
</form>

</body>
</html>
