<?php 
include("../config.php");

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM prodi WHERE id_prodi=$id")
);

if (isset($_POST['update'])) {
    $nama_prodi = $_POST['nama_prodi'];
    $id_kampus = $_POST['id_kampus'];

    $sql = "
        UPDATE prodi 
        SET nama_prodi='$nama_prodi', id_kampus=$id_kampus 
        WHERE id_prodi=$id
    ";

    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Prodi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Edit Prodi</h2>

<form method="POST">

    <label>Nama Prodi</label>
    <input type="text" name="nama_prodi" class="form-control mb-2" 
           value="<?= $data['nama_prodi'] ?>" required>

    <label>Pilih Kampus</label>
    <select name="id_kampus" class="form-control mb-2" required>
        <?php
        $kampus = mysqli_query($conn, "SELECT * FROM kampus");
        while($k = mysqli_fetch_assoc($kampus)):
        ?>
        <option value="<?= $k['id_kampus'] ?>" 
                <?= $k['id_kampus'] == $data['id_kampus'] ? 'selected' : '' ?>>
            <?= $k['nama_kampus'] ?>
        </option>
        <?php endwhile; ?>
    </select>

    <button type="submit" name="update" class="btn btn-warning">Update</button>

</form>

</body>
</html>
