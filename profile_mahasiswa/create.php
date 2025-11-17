<?php 
include("../config.php");

if (isset($_POST['submit'])) {

    $id_prodi = $_POST['id_prodi'];
    $nama = $_POST['nama_mahasiswa'];
    $alamat = $_POST['alamat_mahasiswa'];

    $sql = "
        INSERT INTO profile_mahasiswa(id_prodi, nama_mahasiswa, alamat_mahasiswa)
        VALUES($id_prodi, '$nama', '$alamat')
    ";
    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Profile Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Tambah Profile Mahasiswa</h2>

<form method="POST">

    <label>Nama Mahasiswa</label>
    <input type="text" name="nama_mahasiswa" class="form-control mb-2" required>

    <label>Alamat Mahasiswa</label>
    <textarea name="alamat_mahasiswa" class="form-control mb-2"></textarea>

    <label>Pilih Prodi (Belum Punya Profile)</label>
    <select name="id_prodi" class="form-control mb-2" required>
        <option value="">-- Pilih Prodi --</option>

        <?php
        // Ambil prodi yang belum memiliki profile
        $sql = "
            SELECT p.id_prodi, p.nama_prodi, k.nama_kampus
            FROM prodi p
            JOIN kampus k ON p.id_kampus = k.id_kampus
            WHERE p.id_prodi NOT IN (SELECT id_prodi FROM profile_mahasiswa)
        ";
        $prodi = mysqli_query($conn, $sql);

        while($p = mysqli_fetch_assoc($prodi)):
        ?>
            <option value="<?= $p['id_prodi'] ?>">
                <?= $p['nama_prodi'] ?> - <?= $p['nama_kampus'] ?>
            </option>
        <?php endwhile; ?>
    </select>

    <button type="submit" name="submit" class="btn btn-primary">Simpan</button>

</form>

</body>
</html>
