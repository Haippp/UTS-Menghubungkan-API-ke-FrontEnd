<?php
require_once('./orm/PelangganORM.php');

$API_KARYAWAN = 'http://localhost:8080/api/karyawan/';
$id = isset($_GET['id']) ? $_GET['id'] : null;
$url = $API_KARYAWAN . $id;
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE"); // Mengatur metode ke DELETE
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
$resultCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
echo "<script>alert('Data berhasil dihapus'); window.location.href='?page=karyawan';</script>";

?>