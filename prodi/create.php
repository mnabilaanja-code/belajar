<?php 
include("../config.php");

if (isset($_POST['submit'])) {
    $nama_prodi = $_POST['nama_prodi'];
    $id_kampus = $_POST['id_kampus'];

    $sql = "INSERT INTO prodi(id_kampus, nama_prodi) VALUES($id_kampus, '$nama_prodi')";
    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Prodi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Tambah Prodi</h2>

<form method="POST" class="mt-3">

    <label>Nama Prodi</label>
    <input type="text" name="nama_prodi" class="form-control mb-2" required>

    <label>Pilih Kampus</label>
    <select name="id_kampus" class="form-control mb-2" required>
        <option value="">-- Pilih Kampus --</option>
        <?php
        $kampus = mysqli_query($conn, "SELECT * FROM kampus");
        while($k = mysqli_fetch_assoc($kampus)):
        ?>
        <option value="<?= $k['id_kampus'] ?>"><?= $k['nama_kampus'] ?></option>
        <?php endwhile; ?>
    </select>

    <button type="submit" name="submit" class="btn btn-primary">Simpan</button>

</form>

</body>
</html>
