<?php include("../config.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Prodi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Data Program Studi</h2>

<a href="create.php" class="btn btn-primary mb-3">Tambah Prodi</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama Prodi</th>
        <th>Kampus</th>
        <th>Aksi</th>
    </tr>

    <?php
    $sql = "
        SELECT p.*, k.nama_kampus 
        FROM prodi p
        JOIN kampus k ON p.id_kampus = k.id_kampus
    ";

    $result = mysqli_query($conn, $sql);
    while($row = mysqli_fetch_assoc($result)):
    ?>
    <tr>
        <td><?= $row['id_prodi'] ?></td>
        <td><?= $row['nama_prodi'] ?></td>
        <td><?= $row['nama_kampus'] ?></td>
        <td>
            <a href="update.php?id=<?= $row['id_prodi'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?= $row['id_prodi'] ?>" class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
