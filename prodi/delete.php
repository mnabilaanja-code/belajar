<?php
include("../config.php");

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM prodi WHERE id_prodi=$id");

header("Location: index.php");
