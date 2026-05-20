<?php
$conn = mysqli_connect("localhost", "root", "", "osn");

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];

mysqli_query($conn, "INSERT INTO peserta (nama, email, password) VALUES ('$nama','$email','$password')");

echo "Pendaftaran berhasil!";
?>