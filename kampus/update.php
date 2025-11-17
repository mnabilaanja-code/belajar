<?php 
include("../config.php");

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM kampus WHERE id_kampus=$id"));

if (isset($_POST['update'])) {
    $nama = $_POST['nama_kampus'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "UPDATE kampus SET nama_kampus='$nama', alamat='$alamat' WHERE id_kampus=$id");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kampus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Edit Kampus</h2>

<form method="POST">
    <input type="text" name="nama_kampus" class="form-control mb-2" value="<?= $data['nama_kampus'] ?>">
    <input type="text" name="alamat" class="form-control mb-2" value="<?= $data['alamat'] ?>">
    <button type="submit" name="update" class="btn btn-warning">Update</button>
</form>

</body>
</html>
