<?php
session_start();
require_once "../../config.php";

$id=$_GET['id'];

$result = mysqli_query($db,"DELETE FROM jabatan WHERE id='$id'");
$_SESSION['berhasil'] = "Jabatan berhasil dihapus";
header("Location: jabatan.php");
exit();
?>