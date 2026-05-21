<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'db_absenpkl';
$db = new mysqli($host, $user, $pass,$dbname);

// if(!$db){
//     echo "Koneksi Gagal" . mysqli_connect_error();
// }else{
//     echo "koneksi BErhasil";
// }

$url = 'http://localhost/Absensi/';
?>