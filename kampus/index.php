<?php include("../config.php"); ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kampus</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Data Kampus</h2>
<a href="create.php" class="btn btn-primary mb-3">Tambah Kampus</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Nama Kampus</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    <?php
    $result = mysqli_query($conn, "SELECT * FROM kampus");
    while($row = mysqli_fetch_assoc($result)) {
    ?>
    <tr>
        <td><?= $row['id_kampus'] ?></td>
        <td><?= $row['nama_kampus'] ?></td>
        <td><?= $row['alamat'] ?></td>
        <td>
            <a href="update.php?id=<?= $row['id_kampus'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?= $row['id_kampus'] ?>" class="btn btn-danger btn-sm">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
