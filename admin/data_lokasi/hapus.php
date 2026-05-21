<?php
session_start();
require_once "../../config.php";

$id=$_GET['id'];

$result = mysqli_query($db,"DELETE FROM lokasi_absen WHERE id='$id'");
$_SESSION['berhasil'] = "Lokasi berhasil dihapus";
header("Location: lokasi_absen.php");
exit();
?>