<?php 
include("../config.php");

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT pm.*, p.nama_prodi
        FROM profile_mahasiswa pm
        JOIN prodi p ON pm.id_prodi = p.id_prodi
        WHERE pm.id_profile=$id
    ")
);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_mahasiswa'];
    $alamat = $_POST['alamat_mahasiswa'];

    $sql = "
        UPDATE profile_mahasiswa
        SET nama_mahasiswa='$nama', alamat_mahasiswa='$alamat'
        WHERE id_profile=$id
    ";

    mysqli_query($conn, $sql);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Profile Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-4">

<h2>Edit Profile Mahasiswa</h2>

<form method="POST">

    <label>Nama Mahasiswa</label>
    <input type="text" name="nama_mahasiswa" class="form-control mb-2" 
           value="<?= $data['nama_mahasiswa'] ?>" required>

    <label>Alamat Mahasiswa</label>
    <textarea name="alamat_mahasiswa" class="form-control mb-2"><?= $data['alamat_mahasiswa'] ?></textarea>

    <label>Prodi (Tidak dapat diubah)</label>
    <input type="text" class="form-control mb-3" 
           value="<?= $data['nama_prodi'] ?>" disabled>

    <button type="submit" name="update" class="btn btn-warning">Update</button>

</form>

</body>
</html>
