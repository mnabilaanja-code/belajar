<?php 
include("../config.php");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM kampus WHERE id_kampus=$id");
header("Location: index.php");
?>
